<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureCustomerPasswordChanged;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// Menghubungkan file route web, API, perintah Artisan, dan health check.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Mendaftarkan alias middleware untuk pemeriksaan peran pengguna.
    ->withMiddleware(function (Middleware $middleware): void {
    // Mendaftarkan alias middleware untuk pemeriksaan hak akses.
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'customer.password.changed' => EnsureCustomerPasswordChanged::class,
        ]);
    })
    // Mengatur format respons JSON untuk request API atau request JSON.
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
