<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekSudahLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login?
        // Auth::check() akan otomatis merestore session dari cookie 'remember_token'
        // jika session browser sudah habis.
        if (Auth::check()) {
            // 2. Jika sudah login, jangan kasih masuk halaman login lagi.
            // Lempar langsung ke dashboard
            return redirect('/dashboard');
        }

        // 3. Jika belum login, silakan lanjut buka halaman yang diminta (halaman login)
        return $next($request);
    }
}
