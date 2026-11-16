<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'menu_id',
])]
class Recipe extends Model
{
    use HasFactory;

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