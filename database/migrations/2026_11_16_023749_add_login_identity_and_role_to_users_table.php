<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan identitas login dan peran pengguna.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Username untuk akun Kasir dan Manajer.
            $table->string('username', 50)
                ->nullable()
                ->unique()
                ->after('name');

            // Nomor HP untuk akun Pelanggan.
            $table->string('phone', 20)
                ->nullable()
                ->unique()
                ->after('username');

            // Menentukan peran setiap pengguna.
            $table->string('role', 20)
                ->default('pelanggan')
                ->after('phone');

            // Penanda wajib ganti password setelah direset.
            $table->boolean('must_change_password')
                ->default(false)
                ->after('password');

            // Email tidak wajib karena Pelanggan memakai nomor HP.
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Menghapus kolom tambahan jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropUnique(['username']);
            $table->dropUnique(['phone']);

            $table->dropColumn([
                'username',
                'phone',
                'role',
                'must_change_password',
            ]);

            // Email tetap nullable karena akun pelanggan
            // memang tidak diwajibkan memiliki email.
        });
    }
};