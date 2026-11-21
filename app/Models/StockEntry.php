<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ingredient_id',
    'recorded_by',
    'entry_date',
    'quantity',
])]
/** Riwayat penambahan stok bahan yang dicatat oleh pengguna. */
class StockEntry extends Model
{
    use HasFactory;

    /**
     * Mengatur tipe data atribut stok masuk.
     */
    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'quantity' => 'decimal:3',
        ];
    }

    /**
     * Catatan stok masuk dimiliki oleh satu bahan.
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    /**
     * Catatan stok masuk dicatat oleh satu pengguna.
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
