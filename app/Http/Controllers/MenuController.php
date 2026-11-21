<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu.
     */
    public function index(Request $request)
    {
        $query = Menu::with(['category', 'recipe'])
            ->withCount('recipe');

        // Pencarian berdasarkan kode atau nama menu.
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Penyaringan kategori.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Penyaringan status menu.
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        $menus = $query
            ->orderBy('code', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = MenuCategory::orderBy('name')->get();

        return view('menus.index', compact('menus', 'categories'));
    }

    /**
     * Menampilkan formulir tambah menu.
     */
    public function create()
    {
        $categories = MenuCategory::orderBy('name')->get();

        return view('menus.create', compact('categories'));
    }

    /**
     * Menyimpan menu baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:menus,code'],
            'category_id' => ['required', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'gt:0'],
            'is_active' => ['required', 'boolean'],
        ], [
            'code.required' => 'Kode menu wajib diisi.',
            'code.unique' => 'Kode menu sudah digunakan.',
            'code.max' => 'Kode menu maksimal 30 karakter.',
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 100 karakter.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.gt' => 'Harga jual harus lebih dari nol.',
            'is_active.required' => 'Status menu wajib dipilih.',
            'is_active.boolean' => 'Status menu tidak valid.',
        ]);

        Menu::create($validated);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit menu.
     */
    public function edit(Menu $menu)
    {
        $categories = MenuCategory::orderBy('name')->get();

        return view('menus.edit', compact('menu', 'categories'));
    }

    /**
     * Memperbarui data menu.
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('menus', 'code')->ignore($menu->id),
            ],
            'category_id' => ['required', 'exists:menu_categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'gt:0'],
            'is_active' => ['required', 'boolean'],
        ], [
            'code.required' => 'Kode menu wajib diisi.',
            'code.unique' => 'Kode menu sudah digunakan oleh menu lain.',
            'code.max' => 'Kode menu maksimal 30 karakter.',
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 100 karakter.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.gt' => 'Harga jual harus lebih dari nol.',
            'is_active.required' => 'Status menu wajib dipilih.',
            'is_active.boolean' => 'Status menu tidak valid.',
        ]);

        $menu->update($validated);

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Menghapus menu jika belum digunakan.
     */
    public function destroy(Menu $menu)
    {
        if ($menu->recipe()->exists()) {
            return redirect()
                ->route('menus.index')
                ->with('error', 'Menu tidak dapat dihapus karena sudah memiliki resep.');
        }

        if ($menu->orderDetails()->exists()) {
            return redirect()
                ->route('menus.index')
                ->with('error', 'Menu tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}