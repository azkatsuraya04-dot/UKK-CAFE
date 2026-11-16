<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel order_details.
     */
    public function up(): void
    {
        Schema::create('order_details', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Relasi ke tabel orders
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Relasi ke tabel menus
            $table->foreignId('menu_id')
                ->constrained('menus')
                ->restrictOnDelete();

            // Jumlah porsi yang dipesan
            $table->unsignedInteger('quantity');

            // Snapshot harga jual saat pesanan dibuat
            $table->decimal('unit_price_at_order', 14, 2);

            // Jumlah harga untuk item ini
            $table->decimal('subtotal_item', 14, 2);

            // created_at dan updated_at
            $table->timestamps();

            // Mempercepat pencarian detail berdasarkan pesanan
            $table->index('order_id');
        });
    }

    /**
     * Menghapus tabel order_details.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};