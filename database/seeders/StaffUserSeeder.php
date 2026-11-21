<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class StaffUserSeeder extends Seeder
{
    /** Menyiapkan akun awal Manajer dan Kasir dari konfigurasi. */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Manajer Kafe',
                'role' => 'manajer',
                'username' => config('staff.manager.username'),
                'password' => config('staff.manager.password'),
            ],
            [
                'name' => 'Kasir Kafe',
                'role' => 'kasir',
                'username' => config('staff.cashier.username'),
                'password' => config('staff.cashier.password'),
            ],
        ];

        foreach ($accounts as $account) {
            if (
                !is_string($account['username']) ||
                trim($account['username']) === '' ||
                !is_string($account['password']) ||
                strlen($account['password']) < 8
            ) {
                throw new RuntimeException(
                    "Konfigurasi akun {$account['role']} belum lengkap. Periksa file .env."
                );
            }

            User::firstOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'password' => $account['password'],
                    'must_change_password' => false,
                ]
            );
        }
    }
}
