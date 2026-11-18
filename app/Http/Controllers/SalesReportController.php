<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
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
        ], [
            'start_date.required_with' => 'Tanggal awal wajib diisi.',
            'end_date.required_with' => 'Tanggal akhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Periode awal ketika halaman pertama kali dibuka:
        // tanggal 1 bulan berjalan sampai hari ini.
        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? today()->toDateString();

        // Menghitung penjualan setiap menu berdasarkan
        // harga yang tersimpan ketika pesanan dibuat.
        $sales = DB::table('order_details as od')
            ->join('orders as o', 'od.order_id', '=', 'o.id')
            ->join('menus as m', 'od.menu_id', '=', 'm.id')

            ->where('o.status', '!=', 'dibatalkan')
            ->whereDate('o.order_date', '>=', $startDate)
            ->whereDate('o.order_date', '<=', $endDate)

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
            'startDate',
            'endDate',
            'totalQuantity',
            'totalSales'
        ));
    }
}
