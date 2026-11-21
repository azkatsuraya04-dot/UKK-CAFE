<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\RecipeDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Pengujian status ketersediaan resep pada daftar menu Manajer. */
class ManagerMenuAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_menu_list_marks_incomplete_recipe_as_unavailable(): void
    {
        $manager = User::create([
            'name' => 'Manajer Pengujian',
            'username' => 'manager-menu-availability',
            'email' => null,
            'password' => 'Password123',
            'role' => 'manajer',
            'must_change_password' => false,
        ]);

        $categoryId = DB::table('menu_categories')->insertGetId([
            'code' => 'CAT-MENU-AVAILABILITY',
            'name' => 'Kategori Pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $ingredient = Ingredient::create([
            'name' => 'Bahan Uji',
            'base_unit' => 'ml',
            'current_stock' => 100,
            'minimum_stock' => 0,
            'unit_price' => 10,
        ]);

        $completeMenu = Menu::create([
            'code' => 'MNU-TEST-COMPLETE',
            'category_id' => $categoryId,
            'name' => 'Menu Resep Lengkap Uji',
            'selling_price' => 20000,
            'is_active' => true,
        ]);
        $completeRecipe = Recipe::create([
            'menu_id' => $completeMenu->id,
            'is_complete' => true,
        ]);
        RecipeDetail::create([
            'recipe_id' => $completeRecipe->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 10,
        ]);

        $incompleteMenu = Menu::create([
            'code' => 'MNU-TEST-INCOMPLETE',
            'category_id' => $categoryId,
            'name' => 'Menu Resep Tidak Lengkap Uji',
            'selling_price' => 22000,
            'is_active' => true,
        ]);
        $incompleteRecipe = Recipe::create([
            'menu_id' => $incompleteMenu->id,
            'is_complete' => false,
        ]);
        RecipeDetail::create([
            'recipe_id' => $incompleteRecipe->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 10,
        ]);

        $response = $this->actingAs($manager)->get(route('menus.index'));

        $response->assertOk();
        $response->assertSee('Menu Resep Lengkap Uji');
        $response->assertSee('Menu Resep Tidak Lengkap Uji');

        $html = $response->getContent();
        $completeRowPattern = '/<tr\\b[^>]*>(?:(?!<\\/tr>).)*Menu Resep Lengkap Uji(?:(?!<\\/tr>).)*Tersedia(?:(?!<\\/tr>).)*<\\/tr>/s';
        $incompleteRowPattern = '/<tr\\b[^>]*>(?:(?!<\\/tr>).)*Menu Resep Tidak Lengkap Uji(?:(?!<\\/tr>).)*Tidak tersedia(?:(?!<\\/tr>).)*<\\/tr>/s';

        $this->assertMatchesRegularExpression($completeRowPattern, $html);
        $this->assertMatchesRegularExpression($incompleteRowPattern, $html);
    }
}
