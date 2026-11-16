<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel ingredients.
     */
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Identitas bahan dari layanan Supplier
            $table->string('supplier_code', 50)
                ->nullable()
                ->unique();

            // Nama bahan harus unik
            $table->string('name', 100)->unique();

            // Satuan dasar: g, ml, atau pcs
            $table->string('base_unit', 10);

            // Jumlah stok yang tersedia
            $table->decimal('current_stock', 14, 3)
                ->default(0);

            // Batas minimum stok
            $table->decimal('minimum_stock', 14, 3)
                ->default(0);

            // Harga bahan per satuan dasar
            $table->decimal('unit_price', 14, 4)
                ->nullable();

            // Tanggal harga terakhir diperbarui
            $table->date('price_updated_at')
                ->nullable();

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel ingredients.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};