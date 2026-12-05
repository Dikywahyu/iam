<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Karyawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProfilKaryawanController extends Controller
{
    // Menampilkan halaman edit profil mandiri
    public function index()
    {
        // Ambil data karyawan berdasarkan user yang sedang login
        $karyawan = Karyawan::where('user_id_login', Auth::id())->first();
        
        if (!$karyawan) {
            return redirect()->back()->with('error', 'Akun Anda belum terhubung dengan data kepegawaian.');
        }

        return view('kepegawaian.profil.index', compact('karyawan'));
    }

    // Proses update data diri oleh karyawan sendiri
    public function update(Request $request)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->first();
        
        if (!$karyawan) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name'    => 'required|string|max:255',
            'phone'         => 'nullable|string|max:20',
            'alamat'        => 'nullable|string',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        // Karyawan hanya diizinkan mengupdate data kontak/pribadi tertentu (Jabatan & Status dikunci dari admin)
        $karyawan->update([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'gender'        => $request->gender,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
            'phone'         => $request->phone,
            'email'         => $request->email,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Profil mandiri berhasil diperbarui!']);
    }
}