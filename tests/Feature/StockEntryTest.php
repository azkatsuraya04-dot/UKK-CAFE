<?php

namespace Tests\Feature;

use App\Models\StockEntry;
use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pengujian stok masuk, batas minimum, dan laporan bahan menipis. */
class StockEntryTest extends TestCase
{
    use RefreshDatabase;

    private function manager(): User
    {
        return User::create([
            'name' => 'Manajer Pengujian',
            'username' => 'manager-stock-test',
            'email' => null,
            'password' => 'Password123',
            'role' => 'manajer',
            'must_change_password' => false,
        ]);
    }

    private function ingredient(
        string $name,
        float $stock,
        float $minimum
    ): Ingredient {
        return Ingredient::create([
            'name' => $name,
            'base_unit' => 'ml',
            'current_stock' => $stock,
            'minimum_stock' => $minimum,
            'unit_price' => 10,
        ]);
    }

    /**
     * BUTIR 2:
     * Stok bertambah dan riwayat pembelian tersimpan.
     */
    public function test_stock_entry_increases_stock_and_records_transaction(): void
    {
        $manager = $this->manager();

        $ingredient = $this->ingredient(
            'Susu Uji',
            100,
            20
        );

        $response = $this->actingAs($manager)
            ->post(route('stock-entries.store'), [
                'ingredient_id' => $ingredient->id,
                'entry_date' => '2026-11-19',
                'quantity' => '25.500',
            ]);

        $response->assertRedirect(route('stock-entries.index'));

        // Stok awal 100 ml + 25,5 ml = 125,5 ml.
        $this->assertEqualsWithDelta(
            125.5,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );

        // Riwayat stok masuk harus tersimpan.
        $this->assertDatabaseHas('stock_entries', [
            'ingredient_id' => $ingredient->id,
            'recorded_by' => $manager->id,
        ]);

        $entry = StockEntry::firstOrFail();

        $this->assertSame(
            '2026-11-19',
            $entry->entry_date->toDateString()
        );

        $this->assertEqualsWithDelta(
            25.5,
            (float) $entry->quantity,
            0.001
        );
    }

    /**
     * Jumlah stok masuk harus lebih dari nol
     * dan maksimal tiga angka desimal.
     */
    public function test_invalid_stock_entry_quantity_is_rejected(): void
    {
        $manager = $this->manager();

        $ingredient = $this->ingredient(
            'Susu Uji',
            100,
            20
        );

        $invalidQuantities = [
            '0',
            '-1',
            '1.2345',
        ];

        foreach ($invalidQuantities as $quantity) {
            $response = $this->actingAs($manager)
                ->from(route('stock-entries.create'))
                ->post(route('stock-entries.store'), [
                    'ingredient_id' => $ingredient->id,
                    'entry_date' => '2026-11-19',
                    'quantity' => $quantity,
                ]);

            $response->assertSessionHasErrors('quantity');
        }

        // Tidak boleh ada riwayat stok masuk.
        $this->assertDatabaseCount('stock_entries', 0);

        // Stok awal tidak boleh berubah.
        $this->assertEqualsWithDelta(
            100,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );
    }

    /**
     * BUTIR 2:
     * Manajer dapat memperbarui batas minimum.
     * Stok saat ini tidak boleh berubah.
     */
    public function test_manager_can_update_minimum_stock_without_changing_current_stock(): void
    {
        $manager = $this->manager();

        $ingredient = $this->ingredient(
            'Susu Uji',
            150,
            20
        );

        $response = $this->actingAs($manager)
            ->put(route('ingredients.update', $ingredient), [
                'supplier_code' => null,
                'name' => 'Susu Uji',
                'base_unit' => 'ml',
                'minimum_stock' => '200.000',
                'unit_price' => '10',
                'price_updated_at' => null,
            ]);

        $response->assertRedirect(route('ingredients.index'));

        $this->assertEqualsWithDelta(
            200,
            (float) $ingredient->fresh()->minimum_stock,
            0.001
        );

        // Stok aktual harus tetap 150 ml.
        $this->assertEqualsWithDelta(
            150,
            (float) $ingredient->fresh()->current_stock,
            0.001
        );
    }

    /**
     * BUTIR 2:
     * Daftar bahan menipis menggunakan kondisi
     * stok saat ini <= batas minimum.
     */
    public function test_low_stock_report_uses_current_stock_and_minimum_stock(): void
    {
        $manager = $this->manager();

        $equalStock = $this->ingredient(
            'Bahan Stok Sama',
            100,
            100
        );

        $belowStock = $this->ingredient(
            'Bahan Stok Kurang',
            50,
            100
        );

        $availableStock = $this->ingredient(
            'Bahan Stok Aman',
            150,
            100
        );

        $response = $this->actingAs($manager)
            ->get(route('reports.low-stock.index'));

        $response->assertOk();

        // Stok sama dengan minimum harus masuk laporan.
        $response->assertSee('Bahan Stok Sama');

        // Stok di bawah minimum harus masuk laporan.
        $response->assertSee('Bahan Stok Kurang');

        // Stok di atas minimum tidak boleh masuk laporan.
        $response->assertDontSee('Bahan Stok Aman');
    }
}
