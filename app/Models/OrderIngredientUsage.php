<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_detail_id',
    'ingredient_id',
    'quantity_used',
])]
/** Catatan jumlah bahan yang dipakai oleh satu detail pesanan. */
class OrderIngredientUsage extends Model
{
    use HasFactory;

    /**
     * Mengatur tipe data pemakaian bahan.
     */
    protected function casts(): array
    {
        return [
            'quantity_used' => 'decimal:3',
        ];
    }

    /**
     * Pemakaian bahan dimiliki oleh satu detail pesanan.
     */
    public function orderDetail(): BelongsTo
    {
        return $this->belongsTo(OrderDetail::class);
    }

    /**
     * Pemakaian bahan mengacu pada satu bahan.
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
}
