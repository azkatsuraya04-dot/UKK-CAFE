<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Menjalankan seeder akun staf dan kategori menu. */
    public function run(): void
    {
        $this->call([
            StaffUserSeeder::class,
            MenuCategorySeeder::class,
        ]);
    }
}
