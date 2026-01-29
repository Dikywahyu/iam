<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class UserController extends Controller
{
    // // ✅ Ambil semua user untuk DataTable
    public function getAll()
    {
        $query = User::with('roles');

        // Jika user yang login BUKAN Super Admin, sembunyikan user Super Admin
        if (!auth()->user()->hasRole('Super Admin')) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'Super Admin');
            });
        }

        $users = $query->get()->map(function ($user) {
            return [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'hashid' => $user->hashid,
                'roles' => $user->roles->pluck('name')->toArray(),
            ];
        });

        return response()->json($users);
    }

    // ✅ Ambil semua role & role yang dimiliki user
    public function getRoles($id)
    {
        $user = User::findByHashid($id);

        $allRoles = Role::select('name')->get();

        // Jika yang login bukan super admin, sembunyikan role 'Super Admin'
        if (!auth()->user()->hasRole('Super Admin')) {
            $allRoles = $allRoles->filter(fn($role) => $role->name !== 'Super Admin');
        }

        $assigned = $user->roles->pluck('name');

        return response()->json([
            'all' => $allRoles->values(), // reset index
            'assigned' => $assigned
        ]);
    }

    // ✅ Update role untuk user
    public function updateRoles(Request $request, $id)
    {
        $user = User::findByHashid($id);
        $roles = $request->roles ?? [];
        $user->syncRoles($roles);

        return response()->json(['message' => 'Role berhasil diperbarui.']);
    }

    public function updateAccount(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        return response()->json([
            'message' => 'Akun berhasil diperbarui.',
            'user' => $user
        ]);
    }

    public function updateCredential(Request $request)
    {
        $request->validate([
            'old_password'     => 'required',
            'new_password'     => 'required|min:8',
            'cold_password'    => 'required|same:new_password',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'message' => 'Password lama salah.'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Update plain password di tabel user_credentials
        $user->credential()->updateOrCreate([], [
            'plain_password' => Crypt::encryptString($request->new_password)
        ]);

        return response()->json([
            'message' => 'Password berhasil diperbarui.'
        ]);
    }

    public function decryptPassword($id)
    {
        $user = User::findByHashid($id);

        // pastikan relasi 'credential' tersedia
        if (!$user->credential || !$user->credential->plain_password) {
            return response()->json([
                'message' => 'Password tidak tersedia.'
            ], 404);
        }

        try {
            $decrypted = Crypt::decryptString($user->credential->plain_password);
            return response()->json(['password' => $decrypted]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mendekripsi password.'
            ], 500);
        }
    }
}
