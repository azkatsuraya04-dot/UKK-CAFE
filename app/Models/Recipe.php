<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'menu_id',
    'is_complete',
])]
/** Resep milik menu beserta status kelengkapan bahan yang berhasil dipetakan. */
class Recipe extends Model
{
    use HasFactory;

    /** Memastikan penanda kelengkapan resep dibaca sebagai boolean. */
    protected function casts(): array
    {
        return [
            'is_complete' => 'boolean',
        ];
    }

    /**
     * Resep dimiliki oleh satu menu.
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Satu resep memiliki banyak detail bahan.
     */
    public function recipeDetails(): HasMany
    {
        return $this->hasMany(RecipeDetail::class);
    }
}