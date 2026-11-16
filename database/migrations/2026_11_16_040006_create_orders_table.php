<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel orders.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Pengguna yang membuat pesanan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Tanggal dan waktu pesanan dibuat
            $table->dateTime('order_date');

            // Nomor meja, wajib untuk pesanan pelanggan APK
            $table->unsignedTinyInteger('table_number')
                ->nullable();

            // Metode pembayaran: tunai atau qris
            $table->string('payment_method', 20);

            // Status awal pesanan
            $table->string('status', 20)
                ->default('baru');

            // Total harga seluruh item sebelum biaya tambahan
            $table->decimal('subtotal', 14, 2)
                ->default(0);

            // Service charge 5%
            $table->decimal('service_charge', 14, 2)
                ->default(0);

            // Pajak 10% dari subtotal + service charge
            $table->decimal('tax', 14, 2)
                ->default(0);

            // Total akhir pesanan
            $table->decimal('total', 14, 2)
                ->default(0);

            // Index untuk kebutuhan pencarian dan laporan
            $table->index(['status', 'order_date']);

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};