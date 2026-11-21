
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Membuat tabel master kategori menu. */
    public function up(): void
    {
        Schema::create('menu_categories', function (Blueprint $table) {
            $table->id();

            // Kode kategori dari master CSV
            $table->string('code', 30)->unique();

            // Nama kategori
            $table->string('name', 100)->unique();

            $table->timestamps();
        });
    }

    /** Menghapus tabel kategori ketika migration dibatalkan. */
    public function down(): void
    {
        Schema::dropIfExists('menu_categories');
    }
};
