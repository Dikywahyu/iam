<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RuanganController extends Controller
{
    // Akses hanya oleh Admin/Petugas Sarpras
    public function __construct()
    {
        // $this->middleware('can:manage-master-sarpras'); 
    }

    public function index(Request $request)
    {
        // 1. Ambil parameter DataTables dari request
        $start = $request->input('start', 0);
        $length = $request->input('length', 10); // Jumlah data per halaman
        $search = $request->input('search.value', ''); // Nilai pencarian global
        $draw = $request->input('draw', 1); // Nomor urut request DataTables

        // 2. Hitung total seluruh data di tabel Ruangan (UNFILTERED)
        $recordsTotal = Ruangan::count();

        // 3. Buat query dasar, dengan default sorting
        $query = Ruangan::orderBy('nama_ruangan', 'asc');

        // 4. Terapkan filter pencarian (jika ada)
        if ($search) {
            // Sesuaikan kolom yang ingin dicari (contoh: nama_ruangan dan deskripsi)
            $query->where('nama_ruangan', 'like', '%' . $search . '%')
                ->orWhere('deskripsi', 'like', '%' . $search . '%');
        }

        // 5. Hitung total data setelah filtering (FILTERED)
        $recordsFiltered = $query->count();

        // 6. Terapkan offset ($start) dan limit ($length)
        $data = $query->offset($start)->limit($length)->get();

        // 7. Kembalikan data dalam format DataTables
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($recordsTotal),
            'recordsFiltered' => intval($recordsFiltered),
            'data' => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_ruangan' => 'required|string|max:100',
            'kode_ruangan' => 'required|string|unique:ruangan,kode_ruangan|max:50',
            'kapasitas' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $ruangan = Ruangan::create($request->all());
            return response()->json([
                'message' => 'Ruangan berhasil ditambahkan.',
                'data' => $ruangan
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan Ruangan.'], 500);
        }
    }

    public function show(string $hashid)
    {
        $ruangan = Ruangan::findByHashid($hashid);
        if (!$ruangan) {
            return response()->json(['message' => 'Data Ruangan tidak ditemukan.'], 404);
        }
        return response()->json($ruangan, 200);
    }

    public function update(Request $request, string $hashid)
    {
        $ruangan = Ruangan::findByHashid($hashid);
        if (!$ruangan) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_ruangan' => 'required|max:100',
            // Validasi Unique kecuali ID saat ini
            'kode_ruangan' => 'required|max:50|unique:ruangan,kode_ruangan,' . $ruangan->id,
            'kapasitas' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $ruangan->update($request->all());
            return response()->json(['message' => 'Ruangan berhasil diperbarui.', 'data' => $ruangan], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui Ruangan.'], 500);
        }
    }

    public function destroy(string $hashid)
    {
        $ruangan = Ruangan::findByHashid($hashid);
        if (!$ruangan) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        // EFISIENSI: Cegah penghapusan jika masih ada riwayat peminjaman ruangan terkait
        if ($ruangan->peminjamanRuangan()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Ruangan ini masih memiliki riwayat peminjaman.',
            ], 409); // Conflict
        }

        try {
            $ruangan->delete();
            return response()->json(['message' => 'Ruangan berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus Ruangan.'], 500);
        }
    }

    // ... method create() dan edit() tidak diperlukan ...
    public function create()
    {
        return response()->json([], 404);
    }
    public function edit($id)
    {
        return response()->json([], 404);
    }
}
