<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel recipes.
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Relasi ke tabel menus
            // Satu menu hanya memiliki satu resep
            $table->foreignId('menu_id')
                ->unique()
                ->constrained('menus')
                ->cascadeOnDelete();

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel recipes.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};