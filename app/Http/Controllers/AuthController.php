<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{
    Auth,
    Hash,
    Storage,
    Http,
    File,
    Crypt,
    Password
};
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\NewUserRegistered;

class AuthController extends Controller
{
    // ✅ Login biasa
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // Ambil value checkbox 'remember' dari form login (jika ada)
        // Jika user mencentang checkbox, nilainya true.
        $remember = $request->boolean('remember');

        // Tambahkan $remember sebagai parameter kedua
        if (!Auth::attempt($credentials)) {
            return back()->withInput()->with('login_failed', 'Email atau password salah.');
        }

        $user = Auth::user();

        // Token tetap dibuat jika Anda memerlukannya untuk API consumption di frontend
        $token = $user->createToken('auth_token')->plainTextToken;

        return redirect()->intended('/dashboard')->with('login_success', 'Berhasil login!');
    }


    // ✅ Login Google (redirect)
    public function redirectToGoogle()
    {
        /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
        return Socialite::driver('google')->stateless()->redirect();
    }

    // ✅ Callback Google Login
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        $randomPassword = Str::random(16);

        // Coba cari atau buat user baru
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => Hash::make($randomPassword),
            ]
        );

        // Jika user baru, ambil avatar dan simpan
        if ($user->wasRecentlyCreated) {
            $avatarUrl = $googleUser->getAvatar();
            $imageContents = Http::get($avatarUrl)->body();

            $filename = Str::uuid() . '.jpg';
            $destinationPath = public_path('uploads/avatars');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            File::put($destinationPath . '/' . $filename, $imageContents);
            $avatarPublicPath = 'uploads/avatars/' . $filename;

            // Update profile_photo setelah user dibuat
            $user->update(['profile_photo' => $avatarPublicPath]);

            // Simpan plain password terenkripsi
            $user->credential()->create([
                'plain_password' => Crypt::encryptString($randomPassword)
            ]);

            // Kirim notifikasi ke user admin (misal)
            $admin = User::find(1); // Ambil user admin
            $admin->notify(new NewUserRegistered($user)); // Kirim notifikas
        }

        // Assign role jika ini user pertama
        if (User::count() === 1) {
            $user->assignRole('super admin');
        }

        // Autentikasi dan redirect
        $token = $user->createToken('auth_token')->plainTextToken;

        // Parameter kedua 'true' akan mengaktifkan "Remember Me" (cookies persistent)
        Auth::login($user, true);

        return redirect()->intended('/dashboard');
    }


    // ✅ Lupa password (mengirim email)
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Reset link sent.'])
            : response()->json(['message' => 'Failed to send reset link.'], 400);
    }

    // ✅ Reset password (pakai token email)
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password has been reset.'])
            : response()->json(['message' => 'Invalid token or email.'], 400);
    }

    // ✅ Ganti password (sudah login)
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password lama salah.']
            ]);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return response()->json(['message' => 'Password berhasil diubah.']);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // atau arahkan ke halaman lain sesuai kebutuhan
    }
}
