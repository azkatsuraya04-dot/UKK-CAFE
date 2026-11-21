
<?php

// Kredensial awal akun staf dibaca oleh StaffUserSeeder dari konfigurasi ini.
return [
    'manager' => [
        'username' => env('STAFF_MANAGER_USERNAME'),
        'password' => env('STAFF_MANAGER_PASSWORD'),
    ],

    'cashier' => [
        'username' => env('STAFF_CASHIER_USERNAME'),
        'password' => env('STAFF_CASHIER_PASSWORD'),
    ],
];
