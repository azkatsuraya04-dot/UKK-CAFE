<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel stock_entries.
     */
    public function up(): void
    {
        Schema::create('stock_entries', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Bahan yang menerima penambahan stok
            $table->foreignId('ingredient_id')
                ->constrained('ingredients')
                ->restrictOnDelete();

            // Pengguna yang mencatat stok masuk
            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Tanggal penambahan stok
            $table->date('entry_date');

            // Jumlah bahan yang ditambahkan
            $table->decimal('quantity', 14, 3);

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel stock_entries.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_entries');
    }
};