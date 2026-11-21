<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;

/** Menyediakan katalog menu untuk aplikasi Pelanggan. */
class MenuController extends Controller
{
    /** Menampilkan menu beserta status ketersediaannya tanpa membuka data resep. */
    public function index(): JsonResponse
    {
        $menus = Menu::query()
            ->with([
                'category',
                'recipe.recipeDetails.ingredient',
            ])
            ->orderBy('code')
            ->get();

        $data = $menus->map(function (Menu $menu): array {
            $recipe = $menu->recipe;
            $details = $recipe?->recipeDetails ?? collect();

            $hasCompleteRecipe = $recipe
                && $recipe->is_complete
                && $details->isNotEmpty()
                && $details->every(fn ($detail) => $detail->ingredient !== null);

            $isSoldOut = false;

            if ($hasCompleteRecipe) {
                $isSoldOut = $details->contains(function ($detail): bool {
                    return (float) $detail->ingredient->current_stock
                        < (float) $detail->quantity;
                });
            }

            $isAvailable = (bool) $menu->is_active
                && $hasCompleteRecipe
                && ! $isSoldOut;

            $availabilityStatus = match (true) {
                ! $menu->is_active => 'nonaktif',
                ! $hasCompleteRecipe => 'tidak_tersedia',
                $isSoldOut => 'habis',
                default => 'tersedia',
            };

            $availabilityLabel = match ($availabilityStatus) {
                'nonaktif' => 'Tidak aktif',
                'tidak_tersedia' => 'Tidak tersedia',
                'habis' => 'Habis',
                default => 'Tersedia',
            };

            return [
                'id' => $menu->id,
                'code' => $menu->code,
                'name' => $menu->name,
                'category' => $menu->category?->name,
                'selling_price' => (float) $menu->selling_price,
                'is_available' => $isAvailable,
                'availability_status' => $availabilityStatus,
                'availability_label' => $availabilityLabel,
            ];
        })->values();

        return response()->json([
            'data' => $data,
        ]);
    }
}
