<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\UnitKerja;
use App\Models\Kepegawaian\Karyawan;
use App\Models\User; // Sesuaikan dengan path model User Anda
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UnitKerjaController extends Controller
{
    /**
     * Menampilkan halaman utama manajemen unit kerja.
     */
    public function index()
    {
        return view('kepegawaian.unit_kerja.index');
    }

    /**
     * Mengambil data unit kerja beserta daftar penanggung jawabnya untuk DataTables (AJAX).
     */
    public function getData()
    {
        // Eager load relasi penanggungJawab
        $unitKerja = UnitKerja::with('penanggungJawab')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $unitKerja
        ]);
    }

    /**
     * Menyimpan atau memperbarui data unit kerja dan penanggung jawabnya.
     */
    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_unit'        => 'required|string|max:255',
            'kode_unit'        => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('unit_kerjas', 'kode_unit')->ignore($request->id),
            ],
            'deskripsi'        => 'nullable|string',
            'azas_peraturan'   => 'nullable|string',
            'tugas'            => 'nullable|string',
            'fungsi'           => 'nullable|string',
            'wewenang'         => 'nullable|string',
            'tanggung_jawab'   => 'nullable|string',
            'hubungan_kerja'   => 'nullable|string',
            'penanggung_jawab' => 'nullable|array', // Array ID user penanggung jawab
            'penanggung_jawab.*' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Gunakan updateOrCreate berdasarkan id jika ada untuk proses edit
        $unitKerja = UnitKerja::updateOrCreate(
            ['id' => $request->id],
            [
                'nama_unit'      => $request->nama_unit,
                'kode_unit'      => $request->kode_unit,
                'deskripsi'      => $request->deskripsi,
                'azas_peraturan' => $request->azas_peraturan,
                'tugas'          => $request->tugas,
                'fungsi'         => $request->fungsi,
                'wewenang'       => $request->wewenang,
                'tanggung_jawab' => $request->tanggung_jawab,
                'hubungan_kerja' => $request->hubungan_kerja,
            ]
        );

        // Sinkronisasi penanggung jawab (tabel pivot unit_kerja_penanggung_jawab)
        if ($request->has('penanggung_jawab')) {
            $unitKerja->penanggungJawab()->sync($request->penanggung_jawab);
        } else {
            $unitKerja->penanggungJawab()->detach(); // Kosongkan jika tidak ada yang dipilih
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data unit kerja dan penanggung jawab berhasil disimpan!',
            'data' => $unitKerja->load('penanggungJawab')
        ]);
    }

    /**
     * Menghapus data unit kerja via AJAX.
     */
    public function destroy($id)
    {
        $unitKerja = UnitKerja::find($id);

        if (!$unitKerja) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data unit kerja tidak ditemukan.'
            ], 404);
        }

        // Hapus relasi pivot terlebih dahulu, lalu hapus unit kerja
        $unitKerja->penanggungJawab()->detach();
        $unitKerja->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data unit kerja berhasil dihapus!'
        ]);
    }
    
    public function getKaryawanByUnit($unitId)
    {
        // Mengambil karyawan berdasarkan ID unit kerja yang terelasi
        $karyawan = Karyawan::where('unit_kerja_id', $unitId)->get();
    
        return response()->json([
            'success' => true,
            'data' => $karyawan
        ]);
    }

    /**
     * Mengambil daftar seluruh user (untuk pilihan penanggung jawab di form modal).
     */
    public function getUsersList()
    {
        $users = User::select('id', 'name', 'email')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }
    
    /**
     * Mengambil daftar seluruh user (untuk pilihan penanggung jawab di form modal).
     */
    public function getUsers()
    {
        $users = User::select('id', 'name', 'email')->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }
}