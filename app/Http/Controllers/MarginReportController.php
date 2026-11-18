<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MarginReportController extends Controller
{
    public function index()
    {
        // Mengambil seluruh menu beserta resep dan bahan.
        $menus = Menu::with([
            'recipe.recipeDetails.ingredient',
        ])
            ->orderBy('code', 'asc')
            ->get();

        // Menghitung HPP dan margin setiap menu.
        foreach ($menus as $menu) {
            $details = $menu->recipe?->recipeDetails ?? collect();

            // Mencari bahan yang belum mempunyai harga.
            $missingPrices = $details->filter(function ($detail) {
                return $detail->ingredient->unit_price === null;
            });

            $hpp = null;

            // HPP dihitung jika resep tersedia,
            // mempunyai detail bahan, dan semua bahan memiliki harga.
            if ($details->isNotEmpty() && $missingPrices->isEmpty()) {
                $totalHpp = 0;

                foreach ($details as $detail) {
                    $totalHpp +=
                        (float) $detail->quantity *
                        (float) $detail->ingredient->unit_price;
                }

                $hpp = round($totalHpp, 2);
            }

            $margin = $hpp !== null
                ? round((float) $menu->selling_price - $hpp, 2)
                : null;

            // Menyimpan hasil perhitungan pada objek menu.
            $menu->setAttribute('hpp_total', $hpp);
            $menu->setAttribute('margin', $margin);

            $menu->setAttribute(
                'hpp_missing_prices',
                $missingPrices
                    ->map(fn ($detail) => $detail->ingredient->name)
                    ->values()
                    ->all()
            );

            $menu->setAttribute(
                'hpp_status',
                $details->isEmpty()
                    ? 'Resep belum tersedia'
                    : ($missingPrices->isNotEmpty()
                        ? 'Harga bahan belum tersedia'
                        : 'Dapat dihitung')
            );
        }

        return view('reports.margin', compact('menus'));
    }
}
