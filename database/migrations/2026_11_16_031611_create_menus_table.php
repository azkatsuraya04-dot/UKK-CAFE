<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel menus.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Nama menu
            $table->string('name', 100);

            // Harga jual menu
            $table->decimal('selling_price', 12, 2);

            // Status aktif atau nonaktif
            $table->boolean('is_active')->default(true);

            // created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel menus.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};