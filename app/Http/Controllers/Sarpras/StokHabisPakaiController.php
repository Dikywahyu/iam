<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\StokHabisPakai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokHabisPakaiController extends Controller
{
    /**
     * Display a listing of the resource (Data untuk Datatables).
     */
    public function index(Request $request)
    { // 1. Ambil parameter DataTables dari request
        $start = $request->input('start', 0);
        $length = $request->input('length', 10); // Jumlah data per halaman
        $search = $request->input('search.value', ''); // Nilai pencarian global
        $draw = $request->input('draw', 1); // Nomor urut request DataTables

        // Ambil parameter sorting
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDirection = $request->input('order.0.dir', 'desc');

        // Kolom yang dapat diurutkan (SESUAIKAN DENGAN FRONTEND ANDA)
        // Asumsi kolom-kolom pada tabel StokHabisPakai
        $columns = [
            'id', // Kolom 0
            'jenis_barang_id', // Kolom 1 (relasi)
            'stok_tersedia', // Kolom 2
            'satuan', // Kolom 3
            // tambahkan kolom lain yang relevan...
        ];
        // Default sorting adalah 'created_at' (sesuai 'latest()' dari query awal Anda)
        $orderColumn = $columns[$orderColumnIndex] ?? 'created_at';


        // 2. Query Dasar: Eager load relasi dan sorting
        $query = StokHabisPakai::with('jenisBarang');

        // Terapkan sorting dari DataTables
        if ($orderColumn == 'jenis_barang_id') {
            // Abaikan sorting kolom relasi atau gunakan default
            $query->latest();
        } else {
            $query->orderBy($orderColumn, $orderDirection);
        }

        // 3. Hitung total seluruh data sebelum filtering (UNFILTERED)
        $recordsTotal = StokHabisPakai::count();

        // 4. Terapkan filter Pencarian Global DataTables (jika ada)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('stok_tersedia', 'like', '%' . $search . '%')
                    ->orWhere('satuan', 'like', '%' . $search . '%');

                // Pencarian di kolom relasi JenisBarang (nama_barang)
                $q->orWhereHas('jenisBarang', function ($qRelasi) use ($search) {
                    $qRelasi->where('nama_barang', 'like', '%' . $search . '%');
                });
            });
        }

        // 5. Hitung total data setelah filtering (FILTERED)
        $recordsFiltered = $query->count();

        // 6. Ambil data dengan offset dan limit
        $data = $query->offset($start)->limit($length)->get();

        // 7. Kembalikan data dalam format DataTables
        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => intval($recordsTotal),
            'recordsFiltered' => intval($recordsFiltered),
            'data' => $data,
        ], 200);
    }

    /**
     * Display the specified resource (Detail Stok).
     */
    public function show(string $hashid) // ID di sini adalah Primary Key (bukan hashid)
    {

        $id = StokHabisPakai::decodeHashid($hashid);
        // Menggunakan findOrFail untuk kemudahan
        $stok = StokHabisPakai::with('jenisBarang')->find($id);


        return response()->json($stok, 200);
    }
    
    // Catatan: Store, Edit, dan Destroy biasanya tidak diperlukan untuk StokHabisPakai.
    // Stok diurus melalui Transaksi Pengadaan (bertambah) dan Pengambilan (berkurang).

    /**
     * Store a newly created resource in storage. (Tidak digunakan, stok dibuat via Pengadaan)
     */
    public function store(Request $request)
    {
        return response()->json(['message' => 'Operasi tidak didukung.'], 405);
    }

    /**
     * Update the specified resource in storage. (Tidak digunakan, stok diupdate via Transaksi)
     */
    public function update(Request $request, string $id)
    {
        return response()->json(['message' => 'Operasi tidak didukung.'], 405);
    }

    /**
     * Remove the specified resource from storage. (Tidak digunakan, hapus stok via JenisBarang delete cascade)
     */
    public function destroy(string $id)
    {
        return response()->json(['message' => 'Operasi tidak didukung.'], 405);
    }
}
