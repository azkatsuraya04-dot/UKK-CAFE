<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IngredientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    // Dashboard Kasir
    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->role === 'manajer') {
            return redirect()->route('ingredients.index');
        }

        if ($request->user()->role === 'kasir') {
            return view('dashboard');
        }

        abort(403);
    })->name('dashboard');

});

// CRUD Bahan khusus Manajer
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::resource('ingredients', IngredientController::class)
        ->except(['show']);
});
