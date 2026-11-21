<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id',
    'menu_id',
    'quantity',
    'unit_price_at_order',
    'hpp_per_unit_at_order',
    'subtotal_item',
])]
/** Baris item dalam pesanan, termasuk snapshot harga saat transaksi. */
class OrderDetail extends Model
{
    use HasFactory;

    /**
     * Mengatur tipe data atribut detail pesanan.
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price_at_order' => 'decimal:2',
            'hpp_per_unit_at_order' => 'decimal:2',
            'subtotal_item' => 'decimal:2',
        ];
    }

    /**
     * Detail pesanan dimiliki oleh satu pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Detail pesanan mengacu pada satu menu.
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Satu detail pesanan dapat memiliki
     * banyak catatan pemakaian bahan.
     */
    public function ingredientUsages(): HasMany
    {
        return $this->hasMany(OrderIngredientUsage::class);
    }
}
