<?php

namespace App\Http\Controllers\Surat;

use App\Http\Controllers\Controller;
use App\Models\Surat\JenisSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisSuratController extends Controller
{
    /**
     * Mengembalikan data JSON untuk DataTable
     */
    public function index()
    {
        $data = JenisSurat::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Menyimpan jenis surat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_surat' => 'required|string|max:255',
            'kode_surat' => 'required|string|unique:jenis_surats,kode_surat',
            'format_nomor_surat' => 'required|string',
            'file_template'       => 'nullable|string',
        ]);

        try {
            // Mengubah string "nama, alamat" menjadi array ["nama", "alamat"]
            $rawFields = $request->input('fields', []);

            // Bersihkan data: trim spasi, ubah ke lowercase, ganti spasi jadi underscore
            $cleanFields = collect($rawFields)
                ->filter() // Menghapus inputan yang kosong
                ->map(fn($f) => str_replace(' ', '_', strtolower(trim($f))))
                ->values()
                ->toArray();

            JenisSurat::create([
                'nama_surat'         => $request->nama_surat,
                'kode_surat'         => strtoupper($request->kode_surat),
                'format_nomor_surat' => $request->format_nomor_surat,
                'fields'             => $cleanFields,
                'file_template'      => $request->file_template,
                'is_active'          => $request->has('is_active') ? true : false,
            ]);

            return response()->json(['message' => 'Jenis surat berhasil ditambahkan!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menyimpan data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Mengambil satu data untuk diedit (via Hashid)
     */
    public function edit($hashid)
    {
        $jenisSurat = JenisSurat::findByHashid($hashid);

        if (!$jenisSurat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $jenisSurat
        ]);
    }

    /**
     * Memperbarui data jenis surat
     */
    public function update(Request $request, $hashid)
    {
        $jenisSurat = JenisSurat::findByHashid($hashid);

        if (!$jenisSurat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $request->validate([
            'nama_surat' => 'required|string|max:255',
            'kode_surat' => 'required|string|unique:jenis_surats,kode_surat,' . $jenisSurat->id,
            'format_nomor_surat' => 'required|string',
        ]);

        try {
            // Mengubah string "nama, alamat" menjadi array ["nama", "alamat"]
            $rawFields = $request->input('fields', []);

            // Bersihkan data: trim spasi, ubah ke lowercase, ganti spasi jadi underscore
            $cleanFields = collect($rawFields)
                ->filter() // Menghapus inputan yang kosong
                ->map(fn($f) => str_replace(' ', '_', strtolower(trim($f))))
                ->values()
                ->toArray();

            $jenisSurat->update([
                'nama_surat'         => $request->nama_surat,
                'kode_surat'         => strtoupper($request->kode_surat),
                'format_nomor_surat' => $request->format_nomor_surat,
                'fields'             => $cleanFields,
                'file_template'      => $request->file_template,
                'is_active'          => $request->has('is_active') ? true : false,
            ]);

            return response()->json(['message' => 'Jenis surat berhasil diperbarui!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui data'], 500);
        }
    }

    /**
     * Menghapus jenis surat
     */
    public function destroy($hashid)
    {
        $jenisSurat = JenisSurat::findByHashid($hashid);

        if (!$jenisSurat) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $jenisSurat->delete();

        return response()->json(['message' => 'Jenis surat berhasil dihapus!']);
    }

    /**
     * Method tambahan: Toggle status aktif/non-aktif
     */
    public function toggleActive($hashid)
    {
        $jenisSurat = JenisSurat::findByHashid($hashid);

        if ($jenisSurat) {
            $jenisSurat->update(['is_active' => !$jenisSurat->is_active]);
            return response()->json(['message' => 'Status berhasil diubah']);
        }

        return response()->json(['message' => 'Gagal mengubah status'], 404);
    }
}
