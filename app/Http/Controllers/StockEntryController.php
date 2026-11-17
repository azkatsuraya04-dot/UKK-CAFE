<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockEntry;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockEntryController extends Controller
{
    /**
     * Menampilkan riwayat stok masuk.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $entries = StockEntry::with([
            'ingredient',
            'recordedBy',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('ingredient', function ($ingredientQuery) use ($search) {
                    $ingredientQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('supplier_code', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Menghitung seluruh riwayat stok masuk.
        $totalEntries = StockEntry::count();

        // Menghitung transaksi stok masuk pada hari ini.
        $todayEntries = StockEntry::whereDate('entry_date', today())
            ->count();

        return view('stock-entries.index', compact(
            'entries',
            'search',
            'totalEntries',
            'todayEntries'
        ));
    }

    /**
     * Menampilkan formulir stok masuk.
     */
    public function create(): View
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view('stock-entries.create', compact('ingredients'));
    }

    /**
     * Menyimpan stok masuk dan menambah stok bahan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ingredient_id' => [
                'required',
                'integer',
                'exists:ingredients,id',
            ],

            'entry_date' => [
                'required',
                'date',
            ],

            'quantity' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,3',
                'max:99999999999.999',
            ],
        ], [
            'ingredient_id.required' => 'Bahan baku wajib dipilih.',
            'ingredient_id.integer' => 'Pilihan bahan tidak valid.',
            'ingredient_id.exists' => 'Bahan yang dipilih tidak ditemukan.',

            'entry_date.required' => 'Tanggal pembelian wajib diisi.',
            'entry_date.date' => 'Format tanggal pembelian tidak valid.',

            'quantity.required' => 'Jumlah pembelian wajib diisi.',
            'quantity.numeric' => 'Jumlah pembelian harus berupa angka.',
            'quantity.gt' => 'Jumlah pembelian harus lebih dari nol.',
            'quantity.decimal' => 'Jumlah maksimal menggunakan tiga angka desimal.',
            'quantity.max' => 'Jumlah pembelian terlalu besar.',
        ]);

        DB::transaction(function () use ($validated) {
            // Mengunci data bahan agar stok tidak salah
            // ketika ada proses perubahan stok bersamaan.
            $ingredient = Ingredient::query()
                ->whereKey($validated['ingredient_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Mencatat riwayat stok masuk.
            StockEntry::create([
                'ingredient_id' => $ingredient->id,
                'recorded_by' => auth()->id(),
                'entry_date' => $validated['entry_date'],
                'quantity' => $validated['quantity'],
            ]);

            // Menambahkan jumlah pembelian ke stok bahan.
            // Penambahan dilakukan langsung di database.
            DB::table('ingredients')
                ->where('id', $ingredient->id)
                ->increment('current_stock', $validated['quantity']);
        });

        return redirect()
            ->route('stock-entries.index')
            ->with('status', 'Stok masuk berhasil dicatat dan persediaan bahan telah diperbarui.');
    }
}
