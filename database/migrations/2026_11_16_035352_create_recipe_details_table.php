<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel recipe_details.
     */
    public function up(): void
    {
        Schema::create('recipe_details', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Relasi ke tabel recipes
            $table->foreignId('recipe_id')
                ->constrained('recipes')
                ->cascadeOnDelete();

            // Relasi ke tabel ingredients
            $table->foreignId('ingredient_id')
                ->constrained('ingredients')
                ->restrictOnDelete();

            // Takaran bahan untuk satu porsi menu
            $table->decimal('quantity', 14, 3);

            // Mencegah bahan yang sama dicatat dua kali
            // dalam satu resep
            $table->unique(
                ['recipe_id', 'ingredient_id'],
                'recipe_details_recipe_ingredient_unique'
            );

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel recipe_details.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_details');
    }
};