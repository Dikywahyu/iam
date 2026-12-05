<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Cabut token jika ada[cite: 1]
            if (method_exists($user, 'token') && $user->token()) {
                $user->token()->revoke();
            }

            // Logout dari session web IAM[cite: 1]
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Jika dipanggil dari SIAKAD (membawa redirect_uri), kembalikan browser ke SIAKAD
        if ($request->filled('redirect_uri')) {
            return redirect()->away($request->input('redirect_uri'));
        }

        return redirect('/auth/login');
    }
}
