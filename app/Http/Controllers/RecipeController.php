<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecipeController extends Controller
{
    /**
     * Menampilkan daftar menu beserta resep, HPP, dan margin.
     */
    public function index()
    {
        // Mengambil menu beserta kategori, resep, dan bahan-bahannya.
        $menus = Menu::with([
            'category',
            'recipe.recipeDetails.ingredient',
        ])
            ->orderBy('code', 'asc')
            ->paginate(10);

        // Menghitung HPP dan margin setiap menu.
        foreach ($menus as $menu) {
            $details = $menu->recipe?->recipeDetails ?? collect();

            // Mencari bahan yang belum memiliki harga.
            $missingPrices = $details->filter(function ($detail) {
                return $detail->ingredient->unit_price === null;
            });

            $hpp = null;

            // HPP hanya dapat dihitung jika resep tersedia
            // dan seluruh bahan memiliki harga.
            if ($details->isNotEmpty() && $missingPrices->isEmpty()) {
                $totalHpp = 0;

                foreach ($details as $detail) {
                    $totalHpp +=
                        (float) $detail->quantity *
                        (float) $detail->ingredient->unit_price;
                }

                $hpp = round($totalHpp, 2);
            }

            // Menyimpan hasil perhitungan sementara pada objek menu.
            $menu->setAttribute('hpp_total', $hpp);

            // Margin = Harga Jual - HPP.
            $menu->setAttribute(
                'margin',
                $hpp !== null
                    ? round((float) $menu->selling_price - $hpp, 2)
                    : null
            );

            // Menyimpan nama bahan yang belum memiliki harga.
            $menu->setAttribute(
                'hpp_missing_prices',
                $missingPrices
                    ->map(fn ($detail) => $detail->ingredient->name)
                    ->values()
                    ->all()
            );
        }

        // Menghitung ringkasan berdasarkan seluruh menu di database.
        $totalMenus = Menu::count();

        $menusWithRecipes = Menu::whereHas('recipe.recipeDetails')
            ->count();

        $menusWithoutRecipes = $totalMenus - $menusWithRecipes;

        return view('recipes.index', compact(
            'menus',
            'totalMenus',
            'menusWithRecipes',
            'menusWithoutRecipes'
        ));
    }

    /**
     * Menampilkan formulir pengaturan resep.
     */
    public function edit(Menu $menu)
    {
        // Mengambil resep dan detail bahan milik menu.
        $menu->load([
            'category',
            'recipe.recipeDetails.ingredient',
        ]);

        // Mengambil seluruh bahan untuk pilihan formulir.
        $ingredients = Ingredient::orderBy('name')->get();

        // Jika resep belum tersedia, gunakan koleksi kosong.
        $recipeDetails = $menu->recipe?->recipeDetails ?? collect();

        return view('recipes.edit', compact(
            'menu',
            'ingredients',
            'recipeDetails'
        ));
    }

    /**
     * Menyimpan atau memperbarui komposisi resep.
     */
    public function update(Request $request, Menu $menu)
    {
        // Memvalidasi data komposisi resep.
        $validated = $request->validate([
            'ingredients' => [
                'required',
                'array',
                'min:1',
            ],

            'ingredients.*.ingredient_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('ingredients', 'id'),
            ],

            'ingredients.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3',
                'max:99999999999.999',
            ],
        ], [
            'ingredients.required' => 'Resep harus memiliki minimal satu bahan.',
            'ingredients.array' => 'Format data bahan tidak valid.',
            'ingredients.min' => 'Resep harus memiliki minimal satu bahan.',

            'ingredients.*.ingredient_id.required' => 'Pilih bahan terlebih dahulu.',
            'ingredients.*.ingredient_id.integer' => 'Pilihan bahan tidak valid.',
            'ingredients.*.ingredient_id.distinct' => 'Bahan yang sama tidak boleh dimasukkan dua kali.',
            'ingredients.*.ingredient_id.exists' => 'Bahan yang dipilih tidak ditemukan.',

            'ingredients.*.quantity.required' => 'Takaran bahan wajib diisi.',
            'ingredients.*.quantity.numeric' => 'Takaran harus berupa angka.',
            'ingredients.*.quantity.gt' => 'Takaran harus lebih dari nol.',
            'ingredients.*.quantity.decimal' => 'Takaran maksimal menggunakan tiga angka desimal.',
            'ingredients.*.quantity.max' => 'Takaran terlalu besar.',
        ]);

        // Menyimpan perubahan dalam satu transaksi database.
        DB::transaction(function () use ($validated, $menu) {

            // Mengambil resep yang sudah ada atau membuat resep baru.
            $recipe = Recipe::firstOrCreate([
                'menu_id' => $menu->id,
            ]);

            // Menghapus komposisi lama.
            $recipe->recipeDetails()->delete();

            // Menyimpan komposisi resep yang baru.
            foreach ($validated['ingredients'] as $detail) {
                $recipe->recipeDetails()->create([
                    'ingredient_id' => $detail['ingredient_id'],
                    'quantity' => $detail['quantity'],
                ]);
            }

            // Komposisi yang disimpan Manajer menjadi resep lengkap yang berlaku.
            $recipe->update(['is_complete' => true]);
        });

        return redirect()
            ->route('recipes.edit', $menu)
            ->with('success', 'Resep berhasil disimpan.');
    }
}