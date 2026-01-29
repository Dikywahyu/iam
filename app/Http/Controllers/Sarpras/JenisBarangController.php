<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\JenisBarang;
use App\Models\Sarpras\StokHabisPakai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class JenisBarangController extends Controller
{
    // Pastikan user memiliki role Admin atau Petugas Sarpras
    public function __construct()
    {
        // $this->middleware('can:manage-master-sarpras'); // Contoh otorisasi
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {

        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $search = $request->input('search.value', '');
        $draw = $request->input('draw', 1);

        // 1. Hitung total seluruh data di tabel (UNFILTERED)
        $recordsTotal = JenisBarang::count();

        // 2. Buat query dasar
        $query = JenisBarang::orderBy('nama_barang', 'asc');

        // 3. Terapkan filter pencarian (jika ada)
        if ($search) {
            $query->where('nama_barang', 'like', '%' . $search . '%')
                ->orWhere('spesifikasi', 'like', '%' . $search . '%')
                ->orWhere('lokasi_standar', 'like', '%' . $search . '%');
        }

        // 4. Hitung total data setelah filtering (FILTERED)
        // Lakukan perhitungan ini SETELAH kriteria pencarian (where/orWhere) ditambahkan
        $recordsFiltered = $query->count();

        // 5. Ambil data untuk halaman saat ini (setelah filtering, offset, dan limit)
        $data = $query->offset($start)->limit($length)->get();

        // 6. Kembalikan dalam format DataTables yang lengkap dan benar
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($recordsTotal),      // Total seluruh data
            'recordsFiltered' => intval($recordsFiltered), // Total data setelah pencarian
            'data' => $data,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang' => 'required|unique:jenis_barang,nama_barang|max:150',
            'spesifikasi' => 'nullable|string',
            'lokasi_standar' => 'nullable|string|max:100',
            'sifat_aset' => ['required', Rule::in(['Individual', 'Habis Pakai'])],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request) {

                $jenisBarang = JenisBarang::create($request->all());

                // ✅ LOGIKA BARU: Jika sifat aset adalah Habis Pakai, inisialisasi Stok Habis Pakai
                if ($jenisBarang->sifat_aset === 'Habis Pakai') {
                    StokHabisPakai::create([
                        'jenis_barang_id' => $jenisBarang->id,
                        'kuantitas_tersedia' => 0, // Mulai dengan stok nol
                    ]);
                }
            });
            return response()->json([
                'message' => 'Jenis Barang berhasil ditambahkan.',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Jenis Barang.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     * Menggunakan HashID dari URL
     * @param  string $hashid
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $hashid)
    {
        try {
            // Dekode hashid menjadi ID asli menggunakan method model 
            $jenisBarang = JenisBarang::findByHashid($hashid);

            return response()->json($jenisBarang, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @param  string $hashid
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, string $hashid)
    {
        try {
            $jenisBarang = JenisBarang::findByHashid($hashid);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            // Validasi Unique kecuali ID saat ini
            'nama_barang' => 'required|max:150|unique:jenis_barang,nama_barang,' . $jenisBarang->id,
            'spesifikasi' => 'nullable|string',
            'lokasi_standar' => 'nullable|string|max:100',
            'sifat_aset' => ['required', Rule::in(['Individual', 'Habis Pakai'])],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::transaction(function () use ($request, $jenisBarang) {
                $jenisBarang->update($request->all());

                // ✅ LOGIKA BARU: Handle Transisi Sifat Aset
                if ($jenisBarang->sifat_aset === 'Habis Pakai' && !$jenisBarang->stokHabisPakai) {
                    // Jika diubah menjadi Habis Pakai dan belum punya record stok
                    StokHabisPakai::create([
                        'jenis_barang_id' => $jenisBarang->id,
                        'kuantitas_tersedia' => 0,
                    ]);
                }
                // Catatan: Transisi dari Habis Pakai ke Individual (atau sebaliknya) harusnya dibatasi,
                // atau Anda harus menghapus data stok lama, tergantung kebijakan.
            });

            return response()->json(['message' => 'Jenis barang berhasil diperbarui.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Jenis Barang.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param  string $hashid
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(string $hashid)
    {
        try {
            $jenisBarang = JenisBarang::findByHashid($hashid);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        // EFISIENSI: Cegah penghapusan jika masih ada aset individual terkait (Protecting Foreign Key)
        if ($jenisBarang->asetIndividual()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Jenis Barang ini masih memiliki Unit Aset terkait.',
            ], 409); // Conflict
        }

        try {
            $jenisBarang->delete();
            return response()->json(['message' => 'Jenis Barang berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus Jenis Barang.'], 500);
        }
    }

    // Method create() dan edit() tidak diperlukan dalam API Full AJAX
    public function create()
    {
        return response()->json([], 404);
    }
    public function edit($id)
    {
        return response()->json([], 404);
    }
}
