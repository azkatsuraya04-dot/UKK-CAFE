<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pengujian validasi nama bahan, normalisasi spasi, dan keunikan. */
class IngredientValidationTest extends TestCase
{
    use RefreshDatabase;

    private function manager(): User
    {
        return User::create([
            'name' => 'Manajer Pengujian',
            'username' => 'manager-ingredient-test',
            'email' => null,
            'password' => 'Password123',
            'role' => 'manajer',
            'must_change_password' => false,
        ]);
    }

    private function createIngredient(string $name): Ingredient
    {
        return Ingredient::create([
            'name' => $name,
            'base_unit' => 'ml',
            'current_stock' => 100,
            'minimum_stock' => 0,
            'unit_price' => 10,
        ]);
    }

    private function validPayload(string $name): array
    {
        return [
            'supplier_code' => null,
            'name' => $name,
            'base_unit' => 'ml',
            'minimum_stock' => 0,
            'unit_price' => 10,
            'price_updated_at' => null,
        ];
    }

    public function test_duplicate_name_with_different_case_is_rejected(): void
    {
        $manager = $this->manager();

        $this->createIngredient('Susu UHT');

        $response = $this->actingAs($manager)->post(
            route('ingredients.store'),
            $this->validPayload('susu uht')
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseCount('ingredients', 1);
    }

    public function test_duplicate_name_with_extra_spaces_is_rejected(): void
    {
        $manager = $this->manager();

        $this->createIngredient('Susu UHT');

        $response = $this->actingAs($manager)->post(
            route('ingredients.store'),
            $this->validPayload('  SUSU UHT  ')
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseCount('ingredients', 1);
    }

    public function test_new_ingredient_name_is_trimmed(): void
    {
        $manager = $this->manager();

        $response = $this->actingAs($manager)->post(
            route('ingredients.store'),
            $this->validPayload('  Sirup Karamel  ')
        );

        $response->assertRedirect(route('ingredients.index'));

        $this->assertDatabaseHas('ingredients', [
            'name' => 'Sirup Karamel',
        ]);
    }

    public function test_update_rejects_another_ingredients_normalized_name(): void
    {
        $manager = $this->manager();

        $this->createIngredient('Susu UHT');

        $coffee = $this->createIngredient('Kopi Arabika');

        $response = $this->actingAs($manager)->put(
            route('ingredients.update', $coffee),
            $this->validPayload('  SUSU UHT  ')
        );

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseHas('ingredients', [
            'id' => $coffee->id,
            'name' => 'Kopi Arabika',
        ]);
    }

    public function test_update_allows_current_ingredient_name(): void
    {
        $manager = $this->manager();

        $ingredient = $this->createIngredient('Susu UHT');

        $response = $this->actingAs($manager)->put(
            route('ingredients.update', $ingredient),
            $this->validPayload('susu uht')
        );

        $response->assertRedirect(route('ingredients.index'));

        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'name' => 'susu uht',
        ]);
    }
}
