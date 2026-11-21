<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan apakah seluruh baris resep berhasil dipetakan.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('recipes', 'is_complete')) {
            Schema::table('recipes', function (Blueprint $table) {
                $table->boolean('is_complete')->default(true);
            });
        }
    }

    /**
     * Menghapus penanda kelengkapan resep.
     */
    public function down(): void
    {
        if (Schema::hasColumn('recipes', 'is_complete')) {
            Schema::table('recipes', function (Blueprint $table) {
                $table->dropColumn('is_complete');
            });
        }
    }
};