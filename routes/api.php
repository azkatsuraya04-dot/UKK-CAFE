<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerOrderController;
use App\Http\Controllers\Api\MenuController;

// Endpoint publik untuk registrasi dan login akun Pelanggan dari APK.
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint khusus Pelanggan yang sudah memiliki token Sanctum.
Route::middleware(['auth:sanctum', 'role:pelanggan'])->group(function () {
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/password', [AuthController::class, 'changePassword']);

    // Fitur katalog dan pesanan hanya dapat dipakai setelah password sementara diganti.
    Route::middleware('customer.password.changed')->group(function () {
        Route::get('/menus', [MenuController::class, 'index']);
        Route::get('/orders', [CustomerOrderController::class, 'index']);
        Route::post('/orders', [CustomerOrderController::class, 'store']);
        Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])
            ->whereNumber('order');
    });
});
