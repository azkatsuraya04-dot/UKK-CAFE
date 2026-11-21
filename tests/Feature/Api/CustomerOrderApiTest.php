<?php

namespace Tests\Feature\Api;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Menguji katalog, pemesanan, pembatasan satu pesanan Baru, dan struk Pelanggan. */
class CustomerOrderApiTest extends TestCase
{
    use RefreshDatabase;

    private ?int $categoryId = null;

    private function customer(string $phone = '081234567890', bool $mustChangePassword = false): User
    {
        return User::create([
            'name' => 'Pelanggan API',
            'phone' => $phone,
            'password' => 'Password123',
            'role' => 'pelanggan',
            'must_change_password' => $mustChangePassword,
        ]);
    }

    private function categoryId(): int
    {
        if ($this->categoryId === null) {
            $this->categoryId = DB::table('menu_categories')->insertGetId([
                'code' => 'CAT-API',
                'name' => 'Kategori API',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $this->categoryId;
    }

    private function ingredient(string $name, float $stock, float $price = 100): Ingredient
    {
        return Ingredient::create([
            'name' => $name,
            'base_unit' => 'ml',
            'current_stock' => $stock,
            'minimum_stock' => 0,
            'unit_price' => $price,
        ]);
    }

    private function menu(string $code, string $name, float $price = 20000, bool $active = true): Menu
    {
        return Menu::create([
            'code' => $code,
            'category_id' => $this->categoryId(),
            'name' => $name,
            'selling_price' => $price,
            'is_active' => $active,
        ]);
    }

    private function recipe(Menu $menu, Ingredient $ingredient, float $quantity = 100, bool $complete = true): Recipe
    {
        $recipe = Recipe::create([
            'menu_id' => $menu->id,
            'is_complete' => $complete,
        ]);

        RecipeDetail::create([
            'recipe_id' => $recipe->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => $quantity,
        ]);

        return $recipe;
    }

    private function orderPayload(Menu $menu): array
    {
        return [
            'table_number' => 4,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ];
    }

    public function test_customer_catalog_returns_availability_without_recipe_details(): void
    {
        $customer = $this->customer();
        $ingredient = $this->ingredient('Susu API', 50);

        $availableMenu = $this->menu('API-001', 'Menu Tersedia');
        $this->recipe($availableMenu, $ingredient, 25);

        $incompleteMenu = $this->menu('API-002', 'Menu Resep Tidak Lengkap');
        $this->recipe($incompleteMenu, $ingredient, 10, false);

        $outOfStockMenu = $this->menu('API-003', 'Menu Habis');
        $this->recipe($outOfStockMenu, $ingredient, 100);

        $inactiveMenu = $this->menu('API-004', 'Menu Nonaktif', 20000, false);
        $this->recipe($inactiveMenu, $ingredient, 10);

        $menuWithoutRecipe = $this->menu('API-005', 'Menu Tanpa Resep');

        $response = $this->actingAs($customer, 'sanctum')->getJson('/api/menus');

        $response->assertOk()
            ->assertJsonPath('data.0.is_available', true)
            ->assertJsonPath('data.1.availability_status', 'tidak_tersedia')
            ->assertJsonPath('data.2.availability_status', 'habis')
            ->assertJsonPath('data.3.availability_status', 'nonaktif')
            ->assertJsonPath('data.4.availability_status', 'tidak_tersedia')
            ->assertJsonMissingPath('data.0.recipe');
    }

    public function test_customer_order_requires_valid_table_and_payment_method(): void
    {
        $customer = $this->customer();
        $ingredient = $this->ingredient('Bahan Validasi API', 500);
        $menu = $this->menu('API-VALID-01', 'Menu Validasi API');
        $this->recipe($menu, $ingredient);

        $this->actingAs($customer, 'sanctum')->postJson('/api/orders', [
            'table_number' => 11,
            'payment_method' => 'transfer',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 1],
            ],
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['table_number', 'payment_method']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_can_create_order_and_stock_is_deducted(): void
    {
        $customer = $this->customer();
        $ingredient = $this->ingredient('Susu Pesanan API', 500, 20);
        $menu = $this->menu('API-ORDER-01', 'Latte API', 20000);
        $this->recipe($menu, $ingredient, 150);

        $response = $this->actingAs($customer, 'sanctum')
            ->postJson('/api/orders', $this->orderPayload($menu));

        $response->assertCreated()
            ->assertJsonPath('data.table_number', 4)
            ->assertJsonPath('data.payment_method', 'qris')
            ->assertJsonPath('data.status', 'baru')
            ->assertJsonPath('data.subtotal', 20000)
            ->assertJsonPath('data.service_charge', 1000)
            ->assertJsonPath('data.tax', 2100)
            ->assertJsonPath('data.total', 23100)
            ->assertJsonPath('data.items.0.menu_name', 'Latte API');

        $this->assertEqualsWithDelta(350, (float) $ingredient->fresh()->current_stock, 0.001);
        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'status' => 'baru',
            'table_number' => 4,
        ]);
    }

    public function test_customer_order_aggregates_shared_ingredient_needs_across_items(): void
    {
        $customer = $this->customer();
        $sharedIngredient = $this->ingredient('Bahan Gabungan API', 350);
        $milk = $this->ingredient('Susu Gabungan API', 1000);

        $latte = $this->menu('API-COMBINE-01', 'Latte Gabungan', 20000);
        $this->recipe($latte, $sharedIngredient, 100);
        RecipeDetail::create([
            'recipe_id' => $latte->recipe->id,
            'ingredient_id' => $milk->id,
            'quantity' => 150,
        ]);

        $mocha = $this->menu('API-COMBINE-02', 'Mocha Gabungan', 25000);
        $this->recipe($mocha, $sharedIngredient, 50);
        RecipeDetail::create([
            'recipe_id' => $mocha->recipe->id,
            'ingredient_id' => $milk->id,
            'quantity' => 100,
        ]);

        $response = $this->actingAs($customer, 'sanctum')->postJson('/api/orders', [
            'table_number' => 5,
            'payment_method' => 'tunai',
            'items' => [
                ['menu_id' => $latte->id, 'quantity' => 2],
                ['menu_id' => $mocha->id, 'quantity' => 3],
            ],
        ]);

        $response->assertCreated();
        $this->assertEqualsWithDelta(0, (float) $sharedIngredient->fresh()->current_stock, 0.001);
        $this->assertEqualsWithDelta(400, (float) $milk->fresh()->current_stock, 0.001);
        $this->assertDatabaseCount('order_details', 2);
    }

    public function test_customer_order_is_rejected_when_combined_stock_is_insufficient(): void
    {
        $customer = $this->customer();
        $sharedIngredient = $this->ingredient('Bahan Kurang Gabungan API', 349);

        $latte = $this->menu('API-SHORT-01', 'Latte Kurang Gabungan', 20000);
        $this->recipe($latte, $sharedIngredient, 100);

        $mocha = $this->menu('API-SHORT-02', 'Mocha Kurang Gabungan', 25000);
        $this->recipe($mocha, $sharedIngredient, 50);

        $this->actingAs($customer, 'sanctum')->postJson('/api/orders', [
            'table_number' => 5,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $latte->id, 'quantity' => 2],
                ['menu_id' => $mocha->id, 'quantity' => 3],
            ],
        ])->assertUnprocessable()
          ->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertEqualsWithDelta(349, (float) $sharedIngredient->fresh()->current_stock, 0.001);
    }

    public function test_customer_can_have_only_one_new_order_at_a_time(): void
    {
        $customer = $this->customer();
        $ingredient = $this->ingredient('Bahan Satu Pesanan', 1000);
        $menu = $this->menu('API-ORDER-02', 'Menu Pesanan');
        $this->recipe($menu, $ingredient, 10);

        $this->actingAs($customer, 'sanctum')
            ->postJson('/api/orders', $this->orderPayload($menu))
            ->assertCreated();

        $this->postJson('/api/orders', $this->orderPayload($menu))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('order');

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_customer_cannot_order_inactive_or_incomplete_menu(): void
    {
        $customer = $this->customer();
        $ingredient = $this->ingredient('Bahan Tidak Layak', 1000);

        $inactive = $this->menu('API-ORDER-03', 'Menu Nonaktif API', 20000, false);
        $this->recipe($inactive, $ingredient);

        $incomplete = $this->menu('API-ORDER-04', 'Menu Tidak Lengkap API');
        $this->recipe($incomplete, $ingredient, 10, false);

        $this->actingAs($customer, 'sanctum')
            ->postJson('/api/orders', $this->orderPayload($inactive))
            ->assertUnprocessable();

        $this->postJson('/api/orders', $this->orderPayload($incomplete))
            ->assertUnprocessable();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_can_only_view_own_orders(): void
    {
        $owner = $this->customer();
        $other = $this->customer('081234567891');
        $ingredient = $this->ingredient('Bahan Riwayat', 1000);
        $menu = $this->menu('API-ORDER-05', 'Menu Riwayat');
        $this->recipe($menu, $ingredient);

        $order = $owner->orders()->create([
            'order_date' => now(),
            'table_number' => 2,
            'payment_method' => 'tunai',
            'status' => 'baru',
            'subtotal' => 20000,
            'service_charge' => 1000,
            'tax' => 2100,
            'total' => 23100,
        ]);
        $order->orderDetails()->create([
            'menu_id' => $menu->id,
            'quantity' => 1,
            'unit_price_at_order' => 20000,
            'hpp_per_unit_at_order' => 10000,
            'subtotal_item' => 20000,
        ]);

        $this->actingAs($other, 'sanctum')
            ->getJson('/api/orders/' . $order->id)
            ->assertNotFound();

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('meta.total', 0);
    }

    public function test_customer_must_change_temporary_password_before_using_order_features(): void
    {
        $customer = $this->customer('081234567892', true);

        $this->actingAs($customer, 'sanctum')
            ->getJson('/api/menus')
            ->assertForbidden()
            ->assertJsonPath('must_change_password', true);

        $this->putJson('/api/password', [
            'current_password' => 'Password123',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertOk();

        $this->getJson('/api/menus')->assertOk();
    }

    public function test_staff_cannot_access_customer_api_features(): void
    {
        $staff = User::create([
            'name' => 'Kasir API',
            'username' => 'kasir-api',
            'password' => 'Password123',
            'role' => 'kasir',
            'must_change_password' => false,
        ]);

        $this->actingAs($staff, 'sanctum')
            ->getJson('/api/menus')
            ->assertForbidden();
    }
}
