<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Services\CafeDataImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Pengujian penanda resep lengkap dan tidak lengkap setelah impor CSV. */
class CafeDataImportCompletenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_marks_only_menu_with_unmapped_recipe_ingredient_as_incomplete(): void
    {
        DB::table('menu_categories')->insert([
            'code' => 'CAT-DRINK',
            'name' => 'Minuman',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $result = app(CafeDataImportService::class)->import(
            UploadedFile::fake()->createWithContent(
                'bahan.csv',
                "kode,nama_bahan,satuan,stok_awal,harga_per_satuan\nBHN-001,Kopi Uji,g,100,200\n"
            ),
            UploadedFile::fake()->createWithContent(
                'menu.csv',
                "kode,nama_menu,kategori,harga_jual\nMNU-001,Menu Tidak Lengkap,Minuman,25000\nMNU-002,Menu Lengkap,Minuman,22000\n"
            ),
            UploadedFile::fake()->createWithContent(
                'resep.csv',
                "kode_menu,nama_bahan,takaran,satuan\nMNU-001,Kopi Uji,18,g\nMNU-001,Susu Tidak Terdaftar,150,ml\nMNU-002,Kopi Uji,20,g\n"
            )
        );

        $incompleteRecipe = Recipe::whereHas('menu', function ($query) {
            $query->where('code', 'MNU-001');
        })->firstOrFail();

        $completeRecipe = Recipe::whereHas('menu', function ($query) {
            $query->where('code', 'MNU-002');
        })->firstOrFail();

        $this->assertFalse($incompleteRecipe->is_complete);
        $this->assertTrue($completeRecipe->is_complete);
        $this->assertSame(1, $result['menus_without_valid_recipe']);
    }
}
