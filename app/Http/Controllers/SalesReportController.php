<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    /** Menyusun laporan jumlah dan nilai penjualan berdasarkan periode/menu. */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => [
                'required_with:end_date',
                'nullable',
                'date_format:Y-m-d',
            ],

            'end_date' => [
                'required_with:start_date',
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],

            'menu_id' => [
                'nullable',
                'integer',
                'exists:menus,id',
            ],
        ], [
            'start_date.required_with' => 'Tanggal awal wajib diisi.',
            'end_date.required_with' => 'Tanggal akhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            'menu_id.exists' => 'Menu yang dipilih tidak ditemukan.',
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? today()->toDateString();

        $selectedMenuId = isset($validated['menu_id'])
            ? (int) $validated['menu_id']
            : null;

        // Daftar menu untuk dropdown filter.
        $menus = Menu::query()
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        $selectedMenu = $menus->firstWhere('id', $selectedMenuId);

        // Query penjualan berdasarkan transaksi dan harga saat transaksi.
        $query = DB::table('order_details as od')
            ->join('orders as o', 'od.order_id', '=', 'o.id')
            ->join('menus as m', 'od.menu_id', '=', 'm.id')
            ->where('o.status', '!=', 'dibatalkan')
            ->whereDate('o.order_date', '>=', $startDate)
            ->whereDate('o.order_date', '<=', $endDate);

        // Jika satu menu dipilih, tampilkan hanya menu tersebut.
        if ($selectedMenuId !== null) {
            $query->where('od.menu_id', $selectedMenuId);
        }

        $sales = $query
            ->select(
                'm.id',
                'm.code',
                'm.name'
            )
            ->selectRaw('SUM(od.quantity) as total_quantity')
            ->selectRaw('SUM(od.subtotal_item) as total_sales')
            ->groupBy(
                'm.id',
                'm.code',
                'm.name'
            )
            ->orderBy('m.code')
            ->get();

        $totalQuantity = (int) $sales->sum('total_quantity');

        $totalSales = (float) $sales->sum(
            fn ($item) => (float) $item->total_sales
        );

        return view('reports.sales', compact(
            'sales',
            'menus',
            'selectedMenu',
            'selectedMenuId',
            'startDate',
            'endDate',
            'totalQuantity',
            'totalSales'
        ));
    }
}
