<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Pengujian HPP, margin, dan pembatasan informasi biaya untuk Kasir. */
class RecipeCostTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $username): User
    {
        return User::create([
            'name' => 'Pengguna Pengujian',
            'username' => $username,
            'email' => null,
            'password' => 'Password123',
            'role' => $role,
            'must_change_password' => false,
        ]);
    }

    private function categoryId(): int
    {
        return DB::table('menu_categories')->insertGetId([
            'code' => 'COST-TEST',
            'name' => 'Kategori Cost Test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function ingredient(
        string $name,
        string $unit,
        float $stock,
        ?float $price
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
        int $categoryId,
        string $code,
        string $name,
        float $price
    ): Menu {
        return Menu::create([
            'code' => $code,
            'category_id' => $categoryId,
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
            $recipe->recipeDetails()->create([
                'ingredient_id' => $ingredient->id,
                'quantity' => $quantity,
            ]);
        }
    }

    /**
     * HPP dan margin harus benar pada halaman data resep.
     */
    public function test_recipe_page_calculates_hpp_and_margin_correctly(): void
    {
        $manager = $this->user('manajer', 'manager-cost-test');
        $categoryId = $this->categoryId();

        $coffee = $this->ingredient('Kopi Cost Uji', 'g', 1000, 200);
        $milk = $this->ingredient('Susu Cost Uji', 'ml', 2000, 20);
        $cup = $this->ingredient('Gelas Cost Uji', 'pcs', 100, 700);

        $menu = $this->menu(
            $categoryId,
            'COST-001',
            'Latte Cost Uji',
            25000
        );

        $this->recipe($menu, [
            [$coffee, 18],
            [$milk, 150],
            [$cup, 1],
        ]);

        $response = $this->actingAs($manager)
            ->get(route('recipes.index'));

        $response->assertOk();

        // HPP = 3.600 + 3.000 + 700 = 7.300.
        $response->assertSee('Rp7.300,00');

        // Margin = 25.000 - 7.300 = 17.700.
        $response->assertSee('Rp17.700,00');
    }

    /**
     * Laporan margin harus memberikan hasil perhitungan
     * yang sama dengan halaman data resep.
     */
    public function test_margin_report_matches_recipe_page_calculation(): void
    {
        $manager = $this->user('manajer', 'manager-report-cost');
        $categoryId = $this->categoryId();

        $coffee = $this->ingredient('Kopi Report Uji', 'g', 1000, 200);
        $milk = $this->ingredient('Susu Report Uji', 'ml', 1000, 20);

        $menu = $this->menu(
            $categoryId,
            'COST-002',
            'Menu Report Uji',
            20000
        );

        $this->recipe($menu, [
            [$coffee, 10],
            [$milk, 100],
        ]);

        // HPP = 2.000 + 2.000 = 4.000.
        // Margin = 20.000 - 4.000 = 16.000.

        $recipeResponse = $this->actingAs($manager)
            ->get(route('recipes.index'));

        $marginResponse = $this->get(
            route('reports.margin.index')
        );

        $recipeResponse->assertOk();
        $marginResponse->assertOk();

        $this->assertSame(
            $this->extractCostValues($recipeResponse->getContent()),
            $this->extractCostValues($marginResponse->getContent())
        );
    }

    /**
     * Mengambil angka HPP dan margin dari hasil HTML.
     */
    private function extractCostValues(string $html): array
    {
        preg_match_all(
            '/Rp4\.000,00|Rp16\.000,00/',
            $html,
            $matches
        );

        $values = $matches[0];

        sort($values);

        return $values;
    }

    /**
     * HPP dan margin tidak boleh dihitung jika ada harga bahan kosong.
     */
    public function test_hpp_and_margin_are_unavailable_when_ingredient_price_is_missing(): void
    {
        $manager = $this->user('manajer', 'manager-missing-price');
        $categoryId = $this->categoryId();

        $coffee = $this->ingredient(
            'Kopi Harga Kosong',
            'g',
            1000,
            null
        );

        $menu = $this->menu(
            $categoryId,
            'COST-003',
            'Menu Harga Kosong',
            25000
        );

        $this->recipe($menu, [
            [$coffee, 18],
        ]);

        $recipeResponse = $this->actingAs($manager)
            ->get(route('recipes.index'));

        $marginResponse = $this->get(
            route('reports.margin.index')
        );

        $recipeResponse->assertOk();
        $marginResponse->assertOk();

        $recipeResponse->assertSee('Harga bahan belum lengkap');
        $marginResponse->assertSee('Harga bahan belum tersedia');

        $recipeResponse->assertDontSee('Rp0,00');
        $marginResponse->assertDontSee('Rp0,00');
    }

    /**
     * HPP dan margin harus mengikuti harga bahan terbaru.
     */
    public function test_hpp_and_margin_update_when_ingredient_price_changes(): void
    {
        $manager = $this->user('manajer', 'manager-price-change');
        $categoryId = $this->categoryId();

        $coffee = $this->ingredient(
            'Kopi Perubahan Harga',
            'g',
            1000,
            100
        );

        $menu = $this->menu(
            $categoryId,
            'COST-004',
            'Menu Harga Berubah',
            5000
        );

        $this->recipe($menu, [
            [$coffee, 10],
        ]);

        $firstResponse = $this->actingAs($manager)
            ->get(route('reports.margin.index'));

        $firstResponse->assertOk();

        // HPP awal 1.000 dan margin 4.000.
        $firstResponse->assertSee('Rp1.000,00');
        $firstResponse->assertSee('Rp4.000,00');

        // Harga bahan berubah dari 100 menjadi 200.
        $coffee->update([
            'unit_price' => 200,
        ]);

        $secondResponse = $this->get(
            route('reports.margin.index')
        );

        $secondResponse->assertOk();

        // HPP baru 2.000 dan margin baru 3.000.
        $secondResponse->assertSee('Rp2.000,00');
        $secondResponse->assertSee('Rp3.000,00');
    }

    /**
     * Kasir tidak boleh melihat informasi HPP dan margin.
     */
    public function test_cashier_order_page_does_not_display_hpp_or_margin(): void
    {
        $cashier = $this->user('kasir', 'cashier-cost-test');
        $categoryId = $this->categoryId();

        $coffee = $this->ingredient(
            'Kopi Kasir Uji',
            'g',
            1000,
            200
        );

        $menu = $this->menu(
            $categoryId,
            'COST-005',
            'Menu Kasir Uji',
            25000
        );

        $this->recipe($menu, [
            [$coffee, 18],
        ]);

        $response = $this->actingAs($cashier)
            ->get(route('orders.create'));

        $response->assertOk();
        $response->assertSee('Menu Kasir Uji');

        $response->assertDontSee('HPP');
        $response->assertDontSee('Margin');
    }
}
