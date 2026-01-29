<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Auth::user()->profile;

        return response()->json([
            'success' => true,
            'data' => $profile ?? [],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:Laki-Laki,Perempuan',
            'position' => 'nullable|string|max:100',
            'bio' => 'nullable|string',
            'status_pernikahan' => 'nullable|in:Belum Menikah,Menikah,Cerai',
            'jumlah_anak' => 'nullable|integer|min:0|max:20',
        ]);

        $user = Auth::user();

        $user->profile()->updateOrCreate([], $validated);

        return redirect()->back()->with('success', 'Profil berhasil disimpan.');
    }
}
