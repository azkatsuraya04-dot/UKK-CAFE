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
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private ?int $categoryId = null;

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

    private function categoryId(): int
    {
        if ($this->categoryId === null) {
            $this->categoryId = DB::table('menu_categories')
                ->insertGetId([
                    'code' => 'CAT-TEST',
                    'name' => 'Kategori Pengujian',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
        }

        return $this->categoryId;
    }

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

    private function submitOrder(User $cashier, array $items)
    {
        return $this->actingAs($cashier)->post(
            route('orders.store'),
            [
                'payment_method' => 'tunai',
                'items' => $items,
            ]
        );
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

        // 2 Latte + 3 Mocha.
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
     * Tidak boleh ada stok yang berkurang.
     */
    public function test_order_is_rejected_when_combined_stock_is_insufficient(): void
    {
        $cashier = $this->cashier();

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
     * Menu otomatis ditampilkan Habis jika stok tidak cukup
     * untuk membuat satu porsi.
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

        $menu = $this->menu(
            'TEST-003',
            'Menu Habis Uji',
            25000
        );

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
     * Menu nonaktif dan menu tanpa resep tidak ditampilkan
     * dalam pilihan transaksi baru.
     */
    public function test_order_form_excludes_inactive_menu_and_menu_without_recipe(): void
    {
        $cashier = $this->cashier();

        $ingredient = $this->ingredient(
            'Bahan Menu Uji',
            'g',
            100,
            100
        );

        $activeMenu = $this->menu(
            'TEST-004',
            'Menu Aktif Uji',
            20000
        );

        $this->recipe($activeMenu, [
            [$ingredient, 10],
        ]);

        $inactiveMenu = $this->menu(
            'TEST-005',
            'Menu Nonaktif Uji',
            22000
        );

        $inactiveMenu->update([
            'is_active' => false,
        ]);

        $this->recipe($inactiveMenu, [
            [$ingredient, 10],
        ]);

        // Menu aktif tetapi belum mempunyai resep.
        $this->menu(
            'TEST-006',
            'Menu Tanpa Resep Uji',
            18000
        );

        $response = $this->actingAs($cashier)
            ->get(route('orders.create'));

        $response->assertOk();
        $response->assertSee('Menu Aktif Uji');
        $response->assertDontSee('Menu Nonaktif Uji');
        $response->assertDontSee('Menu Tanpa Resep Uji');
    }

    /**
     * Menu nonaktif tetap harus ditolak
     * meskipun dikirim melalui request langsung.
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

        $menu = $this->menu(
            'TEST-007',
            'Menu Nonaktif Uji',
            20000
        );

        $menu->update([
            'is_active' => false,
        ]);

        $this->recipe($menu, [
            [$ingredient, 10],
        ]);

        $response = $this->submitOrder($cashier, [
            [
                'menu_id' => $menu->id,
                'quantity' => 1,
            ],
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
     * Menu tanpa resep harus ditolak
     * meskipun dikirim melalui request langsung.
     */
    public function test_menu_without_recipe_cannot_be_ordered_directly(): void
    {
        $cashier = $this->cashier();

        $menu = $this->menu(
            'TEST-008',
            'Menu Tanpa Resep Uji',
            20000
        );

        $response = $this->submitOrder($cashier, [
            [
                'menu_id' => $menu->id,
                'quantity' => 1,
            ],
        ]);

        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('recipes', 0);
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
}
