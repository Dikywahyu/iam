<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            '2fa' => \App\Http\Middleware\Google2FAMiddleware::class,
            'check.api.host' => \App\Http\Middleware\CheckApiHost::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\UpdateUserLastSeen::class,
        ]);

        // Kecualikan route logout web dari validasi CSRF agar Single Logout (SLO) dari SIAKAD berjalan
        $middleware->validateCsrfTokens(except: [
            'auth/logout',
            'logout', // Tambahkan keduanya untuk berjaga-jaga sesuai path asli di routes/web.php Anda
        ]);

        // JANGAN panggil config() di sini.
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();