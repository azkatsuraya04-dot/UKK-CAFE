<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;

class LowStockReportController extends Controller
{
    /** Menampilkan bahan dengan stok di bawah atau sama dengan batas minimum. */
    public function index()
    {
        $ingredients = Ingredient::query()
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->orderBy('name')
            ->get();

        return view('reports.low-stock', compact('ingredients'));
    }
}
