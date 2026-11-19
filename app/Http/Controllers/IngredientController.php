<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    /**
     * Memeriksa keunikan nama bahan tanpa membedakan
     * kapitalisasi dan spasi di awal/akhir.
     */
    private function normalizedNameUniqueRule(
        ?Ingredient $ignore = null
    ): Closure {
        return function ($attribute, $value, $fail) use ($ignore): void {
            if (! is_string($value)) {
                return;
            }

            $normalizedName = mb_strtolower(trim($value), 'UTF-8');

            $query = Ingredient::query()
                ->whereRaw('LOWER(TRIM(name)) = ?', [$normalizedName]);

            if ($ignore !== null) {
                $query->where('id', '!=', $ignore->id);
            }

            if ($query->exists()) {
                $fail(
                    'Nama bahan sudah digunakan. ' .
                    'Perbedaan huruf besar/kecil atau spasi tidak diperbolehkan.'
                );
            }
        };
    }

    /**
     * Membersihkan spasi nama bahan.
     */
    private function normalizeNameInput(Request $request): void
    {
        $name = $request->input('name');

        if (is_string($name)) {
            $request->merge([
                'name' => trim($name),
            ]);
        }
    }

    /**
     * Menampilkan daftar bahan dan filter pencarian.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $status = $request->query('status', 'semua');

        if (! in_array($status, ['semua', 'menipis', 'tersedia'], true)) {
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
        $this->normalizeNameInput($request);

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
                $this->normalizedNameUniqueRule(),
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
        $this->normalizeNameInput($request);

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
                $this->normalizedNameUniqueRule($ingredient),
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

        // Stok saat ini tidak diubah dari form edit.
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
