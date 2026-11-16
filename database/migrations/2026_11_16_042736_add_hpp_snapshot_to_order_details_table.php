<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan snapshot HPP pada detail pesanan.
     */
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {

            // HPP satu porsi ketika pesanan dibuat.
            // NULL berarti HPP belum tersedia saat transaksi.
            $table->decimal('hpp_per_unit_at_order', 14, 2)
                ->nullable()
                ->after('unit_price_at_order');
        });
    }

    /**
     * Menghapus kolom snapshot HPP.
     */
    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropColumn('hpp_per_unit_at_order');
        });
    }
};