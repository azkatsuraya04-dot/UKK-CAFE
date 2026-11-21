<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Pengujian alur pesanan, stok, struk, status, dan pembatalan oleh Kasir. */
class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private ?int $categoryId = null;

    /**
     * Membuat akun Kasir untuk pengujian.
     */
    private function cashier(): User
    {
        return User::create([
            'name' => 'Kasir Pengujian',
            'username' => 'kasir-uji',
            'email' => null,
            'password' => 'Password123',
            'role' => 'kasir',
            'must_change_password' => false,
        ]);
    }

    /**
     * Membuat kategori menu pengujian.
     */
    private function categoryId(): int
    {
        if ($this->categoryId === null) {
            $this->categoryId = DB::table('menu_categories')->insertGetId([
                'code' => 'CAT-TEST',
                'name' => 'Kategori Pengujian',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->categoryId;
    }

    /**
     * Membuat bahan pengujian.
     */
    private function ingredient(
        string $name,
        string $unit,
        float $stock,
        float $price
    ): Ingredient {
        return Ingredient::create([
            'name' => $name,
            'base_unit' => $unit,
            'current_stock' => $stock,
            'minimum_stock' => 0,
            'unit_price' => $price,
        ]);
    }

    /**
     * Membuat menu pengujian.
     */
    private function menu(
        string $code,
        string $name,
        float $price
    ): Menu {
        return Menu::create([
            'code' => $code,
            'category_id' => $this->categoryId(),
            'name' => $name,
            'selling_price' => $price,
            'is_active' => true,
        ]);
    }

    /**
     * Membuat resep dengan beberapa bahan.
     *
     * Format detail:
     * [[$ingredient, $quantity], ...]
     */
    private function recipe(Menu $menu, array $details): void
    {
        $recipe = Recipe::create([
            'menu_id' => $menu->id,
        ]);

        foreach ($details as [$ingredient, $quantity]) {
            RecipeDetail::create([
                'recipe_id' => $recipe->id,
                'ingredient_id' => $ingredient->id,
                'quantity' => $quantity,
            ]);
        }
    }

    /**
     * Mengirim pesanan melalui endpoint Kasir.
     */
    private function submitOrder(User $cashier, array $items): TestResponse
    {
        return $this->actingAs($cashier)->post(route('orders.store'), [
            'table_number' => 1,
            'payment_method' => 'tunai',
            'items' => $items,
        ]);
    }

    /**
     * Nomor meja wajib dipilih saat Kasir membuat pesanan.
     */
    public function test_cashier_order_requires_table_number(): void
    {
        $cashier = $this->cashier();
        $ingredient = $this->ingredient('Bahan Meja Wajib', 'ml', 500, 10);
        $menu = $this->menu('TEST-TABLE', 'Menu Meja Wajib', 20000);
        $this->recipe($menu, [[$ingredient, 100]]);

        $response = $this->actingAs($cashier)->post(route('orders.store'), [
            'payment_method' => 'tunai',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('table_number');
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * Metode pembayaran wajib dipilih saat Kasir membuat pesanan.
     */
    public function test_cashier_order_requires_payment_method(): void
    {
        $cashier = $this->cashier();
        $ingredient = $this->ingredient('Bahan Pembayaran Wajib', 'ml', 500, 10);
        $menu = $this->menu('TEST-PAYMENT', 'Menu Pembayaran Wajib', 20000);
        $this->recipe($menu, [[$ingredient, 100]]);

        $response = $this->actingAs($cashier)->post(route('orders.store'), [
            'table_number' => 1,
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ]);

        $response->assertSessionHasErrors('payment_method');
        $this->assertDatabaseCount('orders', 0);
    }

    /**
     * BUTIR 4:
     * Kebutuhan bahan dari beberapa menu dijumlahkan.
     */
    public function test_combined_ingredient_requirements_are_deducted_correctly(): void
    {
        $cashier = $this->cashier();

        $coffee = $this->ingredient('Kopi Uji', 'g', 1000, 200);
        $milk = $this->ingredient('Susu Uji', 'ml', 2000, 20);

        $latte = $this->menu('TEST-001', 'Latte Uji', 30000);
        $mocha = $this->menu('TEST-002', 'Mocha Uji', 25000);

        $this->recipe($latte, [
            [$coffee, 100],
            [$milk, 150],
        ]);

        $this->recipe($mocha, [
            [$coffee, 50],
            [$milk, 100],
        ]);

        // Pesan 2 Latte dan 3 Mocha.
        $response = $this->submitOrder($cashier, [
            ['menu_id' => $latte->id, 'quantity' => 2],
            ['menu_id' => $mocha->id, 'quantity' => 3],
        ]);

        $response->assertRedirect();

        // Kopi: (100 x 2) + (50 x 3) = 350 g.
        $this->assertEqualsWithDelta(
            650,
            (float) $coffee->fresh()->current_stock,
            0.001
        );

        // Susu: (150 x 2) + (100 x 3) = 600 ml.
        $this->assertEqualsWithDelta(
            1400,
            (float) $milk->fresh()->current_stock,
            0.001
        );

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_details', 2);
    }

    /**
     * BUTIR 4:
     * Pesanan ditolak jika stok bahan gabungan tidak cukup.
     * Stok tidak boleh berkurang.
     */
    public function test_order_is_rejected_when_combined_stock_is_insufficient(): void
    {
        $cashier = $this->cashier();

        // Kebutuhan kopi 350 g, sedangkan stok hanya 349.999 g.
        $coffee = $this->ingredient('Kopi Uji', 'g', 349.999, 200);
        $milk = $this->ingredient('Susu Uji', 'ml', 2000, 20);

        $latte = $this->menu('TEST-001', 'Latte Uji', 30000);
        $mocha = $this->menu('TEST-002', 'Mocha Uji', 25000);

        $this->recipe($latte, [
            [$coffee, 100],
            [$milk, 150],
        ]);

        $this->recipe($mocha, [
            [$coffee, 50],
            [$milk, 100],
        ]);

        $response = $this->submitOrder($cashier, [
            ['menu_id' => $latte->id, 'quantity' => 2],
            ['menu_id' => $mocha->id, 'quantity' => 3],
        ]);

        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_details', 0);

        $this->assertEqualsWithDelta(
            349.999,
            (float) $coffee->fresh()->current_stock,
            0.001
        );

        $this->assertEqualsWithDelta(
            2000,
            (float) $milk->fresh()->current_stock,
            0.001
        );
    }

    /**
     * BUTIR 5:
     * Menu ditampilkan Habis jika stok tidak cukup untuk satu porsi.
     */
    public function test_order_form_marks_menu_habis_when_stock_is_insufficient(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient(
            'Bahan Stok Terbatas',
            'ml',
            5,
            20
        );

        $menu = $this->menu('TEST-003', 'Menu Habis Uji', 25000);

        // Satu porsi membutuhkan 10 ml.
        $this->recipe($menu, [
            [$ingredient, 10],
        ]);

        $response = $this->actingAs($cashier)
            ->get(route('orders.create'));

        $response->assertOk();
        $response->assertSee('Menu Habis Uji');
        $response->assertSee('(Habis)');
        $response->assertSee('data-sold-out="1"', false);
        $response->assertSee('disabled', false);
    }

    /**
     * Semua menu tetap ditampilkan; menu nonaktif dan tanpa resep dinonaktifkan.
     */
    public function test_order_form_shows_but_disables_inactive_menu_and_menu_without_recipe(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient('Bahan Menu Uji', 'g', 100, 100);

        $activeMenu = $this->menu('TEST-004', 'Menu Aktif Uji', 20000);
        $this->recipe($activeMenu, [
            [$ingredient, 10],
        ]);

        $inactiveMenu = $this->menu('TEST-005', 'Menu Nonaktif Uji', 22000);
        $inactiveMenu->update([
            'is_active' => false,
        ]);

        $this->recipe($inactiveMenu, [
            [$ingredient, 10],
        ]);

        // Menu aktif tetapi belum mempunyai resep.
        $menuWithoutRecipe = $this->menu('TEST-006', 'Menu Tanpa Resep Uji', 18000);

        // Menu yang memiliki sebagian detail, tetapi impor resepnya tidak lengkap.
        $menuWithIncompleteRecipe = $this->menu(
            'TEST-009',
            'Menu Resep Tidak Lengkap Uji',
            19000
        );
        $incompleteRecipe = Recipe::create([
            'menu_id' => $menuWithIncompleteRecipe->id,
            'is_complete' => false,
        ]);
        RecipeDetail::create([
            'recipe_id' => $incompleteRecipe->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 10,
        ]);

        $response = $this->actingAs($cashier)
            ->get(route('orders.create'));

        $response->assertOk();
        $response->assertSee('Menu Aktif Uji');
        $response->assertSee('Menu Nonaktif Uji');
        $response->assertSee('Menu Tanpa Resep Uji');
        $response->assertSee('Menu Resep Tidak Lengkap Uji');
        $response->assertSee('(Tidak aktif)');
        $response->assertSee('(Tidak tersedia)');
        $response->assertSee('data-orderable="1"', false);
        $response->assertSee('data-orderable="0"', false);

        $html = $response->getContent();
        $inactiveOptionPattern = '/<option\b(?=[^>]*value="' . $inactiveMenu->id . '")(?![^>]*data-orderable="1")(?=[^>]*disabled)[^>]*>/s';
        $noRecipeOptionPattern = '/<option\b(?=[^>]*value="' . $menuWithoutRecipe->id . '")(?![^>]*data-orderable="1")(?=[^>]*disabled)[^>]*>/s';
        $incompleteRecipeOptionPattern = '/<option\b(?=[^>]*value="' . $menuWithIncompleteRecipe->id . '")(?![^>]*data-orderable="1")(?=[^>]*disabled)[^>]*>/s';

        $this->assertMatchesRegularExpression($inactiveOptionPattern, $html);
        $this->assertMatchesRegularExpression($noRecipeOptionPattern, $html);
        $this->assertMatchesRegularExpression($incompleteRecipeOptionPattern, $html);
    }

    /**
     * Menu nonaktif harus ditolak meskipun request dikirim langsung.
     */
    public function test_inactive_menu_cannot_be_ordered_directly(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient(
            'Bahan Menu Nonaktif',
            'g',
            500,
            100
        );

        $menu = $this->menu('TEST-007', 'Menu Nonaktif Uji', 20000);
        $menu->update([
            'is_active' => false,
        ]);

        $this->recipe($menu, [
            [$ingredient, 10],
        ]);

        $response = $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);

        $this->assertEqualsWithDelta(
            500,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );
    }

    /**
     * Menu tanpa resep harus ditolak meskipun request dikirim langsung.
     */
    public function test_menu_without_recipe_cannot_be_ordered_directly(): void
    {
        $cashier = $this->cashier();

        $menu = $this->menu('TEST-008', 'Menu Tanpa Resep Uji', 20000);

        $response = $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('recipes', 0);
    }


    /**
     * Resep yang hanya terimpor sebagian tidak boleh dipesan langsung.
     */
    public function test_menu_with_incomplete_recipe_cannot_be_ordered_directly(): void
    {
        $cashier = $this->cashier();
        $ingredient = $this->ingredient('Bahan Resep Parsial', 'ml', 500, 10);
        $menu = $this->menu('TEST-010', 'Menu Resep Parsial Uji', 22000);

        $recipe = Recipe::create([
            'menu_id' => $menu->id,
            'is_complete' => false,
        ]);

        RecipeDetail::create([
            'recipe_id' => $recipe->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 100,
        ]);

        $response = $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('orders', 0);
        $this->assertEqualsWithDelta(500, (float) $ingredient->fresh()->current_stock, 0.001);
    }

    /**
     * BUTIR 6:
     * Pembatalan mengembalikan stok hanya satu kali.
     */
    public function test_cancelled_order_restores_stock_only_once(): void
    {
        $cashier = $this->cashier();

        $coffee = $this->ingredient('Kopi Uji', 'g', 500, 200);
        $menu = $this->menu('TEST-001', 'Latte Uji', 30000);

        $this->recipe($menu, [
            [$coffee, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 2],
        ]);

        $order = Order::firstOrFail();

        // Stok awal 500 g, dikurangi 200 g.
        $this->assertEqualsWithDelta(
            300,
            (float) $coffee->fresh()->current_stock,
            0.001
        );

        // Pembatalan pertama.
        $response = $this->actingAs($cashier)
            ->post(route('orders.cancel', $order));

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);

        $this->assertEqualsWithDelta(
            500,
            (float) $coffee->fresh()->current_stock,
            0.001
        );

        // Pembatalan kedua harus ditolak.
        $repeatResponse = $this->actingAs($cashier)
            ->post(route('orders.cancel', $order));

        $repeatResponse->assertSessionHasErrors('status');

        // Stok tetap 500 g.
        $this->assertEqualsWithDelta(
            500,
            (float) $coffee->fresh()->current_stock,
            0.001
        );
    }

    /**
     * BUTIR 7:
     * Perhitungan struk benar dan harga lama tidak berubah.
     */
    public function test_receipt_keeps_original_price_and_correct_calculations(): void
    {
        $cashier = $this->cashier();

        $coffee = $this->ingredient('Kopi Uji', 'g', 1000, 200);
        $menu = $this->menu('TEST-001', 'Latte Uji', 50000);

        $this->recipe($menu, [
            [$coffee, 100],
        ]);

        // Pesan 2 porsi dengan harga Rp50.000 per porsi.
        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 2],
        ]);

        $order = Order::with('orderDetails')->firstOrFail();

        // Subtotal = Rp100.000.
        $this->assertEqualsWithDelta(
            100000,
            (float) $order->subtotal,
            0.01
        );

        // Service 5% = Rp5.000.
        $this->assertEqualsWithDelta(
            5000,
            (float) $order->service_charge,
            0.01
        );

        // Pajak 10% x Rp105.000 = Rp10.500.
        $this->assertEqualsWithDelta(
            10500,
            (float) $order->tax,
            0.01
        );

        // Total = Rp115.500.
        $this->assertEqualsWithDelta(
            115500,
            (float) $order->total,
            0.01
        );

        $this->assertEqualsWithDelta(
            50000,
            (float) $order->orderDetails->first()->unit_price_at_order,
            0.01
        );

        // Harga menu berubah setelah transaksi.
        $menu->update([
            'selling_price' => 90000,
        ]);

        // Struk lama harus tetap memakai harga awal.
        $response = $this->actingAs($cashier)
            ->get(route('orders.show', $order));

        $response->assertOk();
        $response->assertSee('Rp50.000');
        $response->assertSee('Rp100.000');
        $response->assertSee('Rp115.500');

        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'unit_price_at_order' => 50000,
        ]);
    }

    /**
     * BUTIR 6:
     * Status pesanan dapat berubah secara berurutan:
     * Baru -> Diproses -> Selesai.
     */
    public function test_order_status_follows_allowed_sequence(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient('Kopi Status Uji', 'g', 500, 200);
        $menu = $this->menu('TEST-009', 'Menu Status Uji', 30000);

        $this->recipe($menu, [
            [$ingredient, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $order = Order::firstOrFail();

        // Baru -> Diproses.
        $response = $this->actingAs($cashier)->patch(
            route('orders.status', $order),
            ['status' => 'diproses']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'diproses',
        ]);

        // Diproses -> Selesai.
        $response = $this->patch(
            route('orders.status', $order),
            ['status' => 'selesai']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'selesai',
        ]);
    }

    /**
     * Halaman antrean menyediakan tindakan sesuai status pesanan.
     */
    public function test_cashier_queue_displays_the_next_status_action_for_active_orders(): void
    {
        $cashier = $this->cashier();
        $customer = User::create([
            'name' => 'Pelanggan Aplikasi Uji',
            'username' => 'pelanggan-antrian-uji',
            'phone' => '081234567890',
            'email' => null,
            'password' => 'Password123',
            'role' => 'pelanggan',
            'must_change_password' => false,
        ]);

        $newOrder = Order::create([
            'user_id' => $customer->id,
            'order_date' => now(),
            'table_number' => 1,
            'payment_method' => 'tunai',
            'status' => 'baru',
            'subtotal' => 30000,
            'service_charge' => 1500,
            'tax' => 3150,
            'total' => 34650,
        ]);

        $processingOrder = Order::create([
            'user_id' => $cashier->id,
            'order_date' => now()->subMinute(),
            'table_number' => 2,
            'payment_method' => 'qris',
            'status' => 'diproses',
            'subtotal' => 25000,
            'service_charge' => 1250,
            'tax' => 2625,
            'total' => 28875,
        ]);

        $response = $this->actingAs($cashier)
            ->get(route('orders.index', ['status' => 'antrian']));

        $response->assertOk();
        $response->assertSee('Mulai Proses');
        $response->assertSee('Tandai Selesai');
        $response->assertSee(route('orders.status', $newOrder), false);
        $response->assertSee(route('orders.status', $processingOrder), false);
        $response->assertSee('name="status" value="diproses"', false);
        $response->assertSee('name="status" value="selesai"', false);
        $response->assertSee('name="return_to" value="queue"', false);
        $response->assertSee('Struk');
        $response->assertSee('Aksi');
        $response->assertSee('Lihat Struk');
        $response->assertSee('Batalkan Pesanan');
        $response->assertSee(route('orders.cancel', $newOrder), false);
        $response->assertSee(route('orders.show', $newOrder), false);
        $response->assertSee(route('orders.show', $processingOrder), false);
        $response->assertSee('Pelanggan Aplikasi Uji');
    }

    /**
     * Perubahan status dari halaman antrean kembali ke daftar antrean.
     */
    public function test_queue_status_action_returns_cashier_to_the_queue(): void
    {
        $cashier = $this->cashier();
        $customer = User::create([
            'name' => 'Pelanggan Pemesan Uji',
            'username' => 'pelanggan-pemesan-uji',
            'phone' => '081234567891',
            'email' => null,
            'password' => 'Password123',
            'role' => 'pelanggan',
            'must_change_password' => false,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_date' => now(),
            'table_number' => 3,
            'payment_method' => 'tunai',
            'status' => 'baru',
            'subtotal' => 30000,
            'service_charge' => 1500,
            'tax' => 3150,
            'total' => 34650,
        ]);

        $response = $this->actingAs($cashier)->patch(
            route('orders.status', $order),
            [
                'status' => 'diproses',
                'return_to' => 'queue',
            ]
        );

        $response->assertRedirect(route('orders.index', ['status' => 'antrian']));
        $response->assertSessionHas('status', 'Pesanan berhasil mulai diproses.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'diproses',
        ]);

        $completeResponse = $this->patch(
            route('orders.status', $order),
            [
                'status' => 'selesai',
                'return_to' => 'queue',
            ]
        );

        $completeResponse->assertRedirect(route('orders.index', ['status' => 'antrian']));
        $completeResponse->assertSessionHas('status', 'Pesanan berhasil diselesaikan.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'selesai',
        ]);
    }

    /**
     * Pembatalan dari halaman antrean mengembalikan Kasir ke daftar pesanan.
     */
    public function test_cancel_from_queue_returns_to_order_list_and_restores_stock(): void
    {
        $cashier = $this->cashier();
        $ingredient = $this->ingredient('Bahan Batal dari Antrean', 'g', 500, 100);
        $menu = $this->menu('TEST-013', 'Menu Batal dari Antrean', 25000);

        $this->recipe($menu, [
            [$ingredient, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $order = Order::firstOrFail();
        $this->assertEqualsWithDelta(400, (float) $ingredient->fresh()->current_stock, 0.001);

        $response = $this->actingAs($cashier)->post(
            route('orders.cancel', $order),
            ['return_to' => 'queue']
        );

        $response->assertRedirect(route('orders.index'));
        $response->assertSessionHas(
            'status',
            'Pesanan berhasil dibatalkan dan seluruh stok bahan telah dikembalikan.'
        );

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'dibatalkan',
        ]);
        $this->assertEqualsWithDelta(500, (float) $ingredient->fresh()->current_stock, 0.001);
    }

    /**
     * BUTIR 6:
     * Status Baru tidak boleh langsung menjadi Selesai.
     */
    public function test_order_cannot_skip_processing_status(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient('Kopi Skip Uji', 'g', 500, 200);
        $menu = $this->menu('TEST-010', 'Menu Skip Uji', 30000);

        $this->recipe($menu, [
            [$ingredient, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $order = Order::firstOrFail();

        $response = $this->actingAs($cashier)->patch(
            route('orders.status', $order),
            ['status' => 'selesai']
        );

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'baru',
        ]);
    }

    /**
     * BUTIR 6:
     * Status pesanan tidak boleh kembali ke status sebelumnya.
     */
    public function test_order_status_cannot_move_backwards(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient('Kopi Mundur Uji', 'g', 500, 200);
        $menu = $this->menu('TEST-011', 'Menu Mundur Uji', 30000);

        $this->recipe($menu, [
            [$ingredient, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $order = Order::firstOrFail();

        // Pindahkan dahulu ke Diproses.
        $this->actingAs($cashier)->patch(
            route('orders.status', $order),
            ['status' => 'diproses']
        )->assertRedirect();

        // Coba mengembalikan status ke Baru.
        $response = $this->patch(
            route('orders.status', $order),
            ['status' => 'baru']
        );

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'diproses',
        ]);
    }

    /**
     * BUTIR 6:
     * Pesanan yang sudah Diproses tidak boleh dibatalkan,
     * dan stok tidak boleh dikembalikan.
     */
    public function test_processed_order_cannot_be_cancelled(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient('Kopi Batal Uji', 'g', 500, 200);
        $menu = $this->menu('TEST-012', 'Menu Batal Uji', 30000);

        $this->recipe($menu, [
            [$ingredient, 100],
        ]);

        $this->submitOrder($cashier, [
            ['menu_id' => $menu->id, 'quantity' => 1],
        ]);

        $order = Order::firstOrFail();

        // Stok berkurang dari 500 g menjadi 400 g.
        $this->assertEqualsWithDelta(
            400,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );

        // Ubah status menjadi Diproses.
        $this->actingAs($cashier)->patch(
            route('orders.status', $order),
            ['status' => 'diproses']
        )->assertRedirect();

        // Pembatalan harus ditolak.
        $response = $this->post(route('orders.cancel', $order));

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'diproses',
        ]);

        // Stok tetap 400 g dan tidak dikembalikan.
        $this->assertEqualsWithDelta(
            400,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );
    }
}
