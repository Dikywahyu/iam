<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\JabatanFungsional;
use Illuminate\Support\Facades\Validator;

class JabatanFungsionalController extends Controller
{
    // Menampilkan halaman master jabatan fungsional
    public function index()
    {
        return view('kepegawaian.jabatan_fungsional.index');
    }

    // Mengambil data untuk DataTables / List
    public function getData()
    {
        $data = JabatanFungsional::latest()->get();
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    // Simpan atau Update Master Jabatan Fungsional
    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:50|unique:jabatan_fungsional,kode,' . $request->id,
            'nama' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        JabatanFungsional::updateOrCreate(
            ['id' => $request->id],
            [
                'kode'         => $request->kode,
                'nama'         => $request->nama,
                'angka_kredit' => $request->angka_kredit ?? 0,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Data jabatan fungsional berhasil disimpan!']);
    }

    // Hapus Master Jabatan Fungsional
    public function destroy($id)
    {
        JabatanFungsional::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data jabatan fungsional berhasil dihapus!']);
    }
}