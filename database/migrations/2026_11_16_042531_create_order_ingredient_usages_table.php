<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel order_ingredient_usages.
     */
    public function up(): void
    {
        Schema::create('order_ingredient_usages', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Relasi ke detail pesanan
            $table->foreignId('order_detail_id')
                ->constrained('order_details')
                ->cascadeOnDelete();

            // Relasi ke bahan
            $table->foreignId('ingredient_id')
                ->constrained('ingredients')
                ->restrictOnDelete();

            // Jumlah bahan yang digunakan saat pesanan dibuat
            $table->decimal('quantity_used', 14, 3);

            // Mencegah pencatatan bahan yang sama
            // dua kali pada satu detail pesanan
            $table->unique(
                ['order_detail_id', 'ingredient_id'],
                'order_ingredient_usages_detail_ingredient_unique'
            );

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel order_ingredient_usages.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_ingredient_usages');
    }
};