<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    /**
     * Menampilkan daftar bahan dan filter pencarian.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $status = $request->query('status', 'semua');

        if (!in_array($status, ['semua', 'menipis', 'tersedia'], true)) {
            $status = 'semua';
        }

        $ingredients = Ingredient::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('supplier_code', 'like', "%{$search}%");
                });
            })
            ->when($status === 'menipis', function ($query) {
                $query->whereColumn('current_stock', '<=', 'minimum_stock');
            })
            ->when($status === 'tersedia', function ($query) {
                $query->whereColumn('current_stock', '>', 'minimum_stock');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('ingredients.index', compact(
            'ingredients',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan form tambah bahan.
     */
    public function create(): View
    {
        return view('ingredients.create');
    }

    /**
     * Menyimpan bahan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_code' => [
                'nullable',
                'string',
                'max:50',
                'unique:ingredients,supplier_code',
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                'unique:ingredients,name',
            ],

            'base_unit' => [
                'required',
                Rule::in(['g', 'ml', 'pcs']),
            ],

            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,3',
            ],

            'unit_price' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,4',
            ],

            'price_updated_at' => [
                'nullable',
                'date',
            ],
        ]);

        // Stok awal mengikuti default database, yaitu 0.
        Ingredient::create($validated);

        return redirect()
            ->route('ingredients.index')
            ->with('status', 'Bahan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit bahan.
     */
    public function edit(Ingredient $ingredient): View
    {
        return view('ingredients.edit', compact('ingredient'));
    }

    /**
     * Memperbarui data bahan.
     */
    public function update(
        Request $request,
        Ingredient $ingredient
    ): RedirectResponse {
        $validated = $request->validate([
            'supplier_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('ingredients', 'supplier_code')
                    ->ignore($ingredient->id),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredients', 'name')
                    ->ignore($ingredient->id),
            ],

            'base_unit' => [
                'required',
                Rule::in(['g', 'ml', 'pcs']),
            ],

            'minimum_stock' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,3',
            ],

            'unit_price' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,4',
            ],

            'price_updated_at' => [
                'nullable',
                'date',
            ],
        ]);

        // current_stock tidak diubah dari form edit.
        $ingredient->update($validated);

        return redirect()
            ->route('ingredients.index')
            ->with('status', 'Bahan berhasil diperbarui.');
    }

    /**
     * Menghapus bahan yang belum pernah digunakan.
     */
    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $isUsed = $ingredient->recipeDetails()->exists()
            || $ingredient->stockEntries()->exists()
            || $ingredient->orderIngredientUsages()->exists();

        if ($isUsed) {
            return redirect()
                ->route('ingredients.index')
                ->with(
                    'error',
                    'Bahan tidak dapat dihapus karena sudah digunakan dalam data lain.'
                );
        }

        $ingredient->delete();

        return redirect()
            ->route('ingredients.index')
            ->with('status', 'Bahan berhasil dihapus.');
    }
}
