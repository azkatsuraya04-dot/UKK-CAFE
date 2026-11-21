<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'code',
    'category_id',
    'name',
    'selling_price',
    'is_active',
])]
/** Data menu beserta relasi kategori, resep, dan detail pesanan. */
class Menu extends Model
{
    use HasFactory;

    /** Mengubah harga menjadi desimal dan status aktif menjadi boolean. */
    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /** Relasi menu ke satu kategori. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'category_id');
    }

    /** Relasi satu menu ke satu resep. */
    public function recipe(): HasOne
    {
        return $this->hasOne(Recipe::class);
    }

    /** Relasi menu ke seluruh detail pesanan yang pernah menggunakannya. */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
