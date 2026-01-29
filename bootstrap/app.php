<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //🟢 Registrasi middleware alias
        $middleware->alias([
            'guest' => \App\Http\Middleware\CekSudahLogin::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 403 && str_contains($e->getMessage(), 'does not have the right roles')) {
                // Jika request JSON/API
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.'
                    ], 403);
                }

                // Jika request web
                return response()->view('errors.403', [
                    'title' => 'Akses Ditolak',
                    'message' => 'Anda tidak memiliki izin untuk mengakses halaman ini.'
                ], 403);
            }

            return null; // fallback ke default
        });
    })->create();
