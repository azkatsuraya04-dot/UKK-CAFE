<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'supplier_code',
    'name',
    'base_unit',
    'current_stock',
    'minimum_stock',
    'unit_price',
    'price_updated_at',
])]
/** Data bahan baku, stok, satuan dasar, dan harga per satuan. */
class Ingredient extends Model
{
    use HasFactory;

    /**
     * Mengatur tipe data atribut bahan.
     */
    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:3',
            'minimum_stock' => 'decimal:3',
            'unit_price' => 'decimal:4',
            'price_updated_at' => 'date',
        ];
    }

    /**
     * Satu bahan dapat digunakan dalam banyak detail resep.
     */
    public function recipeDetails(): HasMany
    {
        return $this->hasMany(RecipeDetail::class);
    }

    /**
     * Satu bahan dapat memiliki banyak catatan stok masuk.
     */
    public function stockEntries(): HasMany
    {
        return $this->hasMany(StockEntry::class);
    }

    /**
     * Satu bahan dapat digunakan dalam banyak detail pemakaian pesanan.
     */
    public function orderIngredientUsages(): HasMany
    {
        return $this->hasMany(OrderIngredientUsage::class);
    }
}
