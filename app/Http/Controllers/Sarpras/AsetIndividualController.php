<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\AsetIndividual;
use App\Models\Sarpras\JenisBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Notifications\AsetConditionUpdated;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class AsetIndividualController extends Controller
{
    // ... __construct() dan create()/edit() (Tidak terpakai) ...

    // File: app/Http/Controllers/Sarpras/AsetIndividualController.php

    public function index(Request $request)
    {
        // --- 1. Cek Mode Pengambilan Data ---
        // Jika tidak ada parameter DataTables ('draw'), asumsikan ini adalah request non-datatables (dropdown, dll.)
        $isDataTableRequest = $request->filled('draw');

        // Query Dasar
        $query = AsetIndividual::with('jenisBarang');

        // Terapkan Filter Status jika ada di request
        if ($request->filled('status')) {
            // Filter status aset yang diinginkan (misal: 'Tersedia', 'Perbaikan', dll.)
            $query->where('status_aset', $request->status);
        }

        // --- MODE DROPDOWN (Non-DataTables) ---
        if (!$isDataTableRequest) {
            // Mode Dropdown: Ambil semua data tanpa pagination

            // Tambahkan filter spesifik yang dibutuhkan dropdown: hanya aset 'Tersedia'
            // Jika filter 'status' tidak ada di request, tambahkan filter status default:
            if (!$request->filled('status')) {
                $query->where('status_aset', 'Tersedia');
            }

            // Ambil semua data, urutkan, dan kembalikan.
            $data = $query->orderBy('kode_unik', 'asc')->get();

            // Kembalikan dalam format JSON sederhana
            return response()->json([
                'data' => $data,
                'total' => $data->count(),
            ], 200);
        }

        // --- MODE DATATABLES ---

        // 2. Ambil parameter DataTables
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $search = $request->input('search.value', '');
        $draw = $request->input('draw', 1);

        // ... (Logika DataTables yang sudah ada) ...

        // 4. Hitung total seluruh data sebelum filtering
        $recordsTotal = AsetIndividual::count();

        // 5. Terapkan filter Pencarian Global DataTables (jika ada)
        if ($search) {
            // ... (Logika pencarian) ...
            $query->where(function ($q) use ($search) {
                $q->where('kode_unik', 'like', '%' . $search . '%')
                    ->orWhere('status_aset', 'like', '%' . $search . '%');
                $q->orWhereHas('jenisBarang', function ($qRelasi) use ($search) {
                    $qRelasi->where('nama_barang', 'like', '%' . $search . '%');
                });
            });
        }

        // 6. Hitung total data setelah filtering (FILTERED)
        $recordsFiltered = $query->count();

        // 7. Ambil data dengan offset dan limit (Pagination DataTables)
        $data = $query->offset($start)->limit($length)->get();

        // 8. Kembalikan data dalam format DataTables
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
            'jenis_barang_hashid' => 'required',
            'kode_unik' => 'required|string|unique:aset_individual,kode_unik',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'tanggal_perolehan' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Dekode Jenis Barang
            $jenisBarang = JenisBarang::findByHashid($request->jenis_barang_hashid);
            if (!$jenisBarang) {
                return response()->json(['message' => 'Jenis Barang tidak valid.'], 422);
            }

            $aset = AsetIndividual::create([
                'jenis_barang_id' => $jenisBarang->id,
                'kode_unik' => $request->kode_unik,
                'kondisi' => $request->kondisi,
                'status_aset' => 'Tersedia',
                'tanggal_perolehan' => $request->tanggal_perolehan,
            ]);

            return response()->json(['message' => 'Aset berhasil dicatat.', 'data' => $aset], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mencatat Aset.'], 500);
        }
    }

    public function show(string $hashid)
    {
        // EFISIENSI: Eager load jenisBarang saat show
        $id = AsetIndividual::decodeHashid($hashid);

        if (!$id) {
            return response()->json(['message' => 'Hashid tidak valid.'], 404);
        }

        $aset = AsetIndividual::with('jenisBarang')->find($id);

        if (!$aset) {
            return response()->json(['message' => 'Aset tidak ditemukan.'], 404);
        }
        return response()->json($aset, 200);
    }

    public function update(Request $request, string $hashid)
    {
        // Decode hashid → dapatkan ID asli
        $id = AsetIndividual::decodeHashid($hashid);

        // Jika hashid tidak valid
        if (!$id) {
            return response()->json(['message' => 'Hashid tidak valid.'], 404);
        }

        // Cari aset berdasarkan ID
        $aset = AsetIndividual::find($id);
        if (!$aset) {
            return response()->json(['message' => 'Aset tidak ditemukan.'], 404);
        }

        $oldCondition = $aset->kondisi;

        // Validasi
        $validator = Validator::make($request->all(), [
            'kode_unik' => 'required|string|unique:aset_individual,kode_unik,' . $aset->id,
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status_aset' => 'required|in:Tersedia,Dipinjam,Perbaikan,Musnah',
            'tanggal_perolehan' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data
        try {
            $aset->update($request->only('kode_unik', 'kondisi', 'status_aset', 'tanggal_perolehan'));
            $newCondition = $aset->kondisi;
            // Hanya kirim notifikasi jika:
            // 1. Kondisi baru BUKAN 'Baik'
            // 2. DAN kondisi baru BERBEDA dari kondisi lama (untuk menghindari spam notifikasi)
            if ($newCondition != 'Baik' && $newCondition != $oldCondition) {

                // Ambil pengguna dengan permission 'Sarpras'
                $sarprasUsers = User::permission('Sarpras')->get();

                // Kirim notifikasi
                if ($sarprasUsers->isNotEmpty()) {
                    Notification::send($sarprasUsers, new AsetConditionUpdated($aset, $newCondition));
                }
            }
            return response()->json([
                'message' => 'Aset berhasil diperbarui.',
                'data' => $aset
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Aset.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function destroy(string $hashid)
    {
        $aset = AsetIndividual::findByHashid($hashid);
        if (!$aset) {
            return response()->json(['message' => 'Aset tidak ditemukan.'], 404);
        }

        // EFISIENSI: Cegah penghapusan jika aset sedang dipinjam atau dalam perbaikan
        if ($aset->status_aset !== 'Tersedia') {
            return response()->json([
                'message' => 'Gagal menghapus. Aset sedang dalam status ' . $aset->status_aset . '.',
            ], 409);
        }

        try {
            $aset->delete();
            return response()->json(['message' => 'Aset berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus Aset.'], 500);
        }
    }

    public function create()
    {
        return response()->json([], 404);
    }
    public function edit($id)
    {
        return response()->json([], 404);
    }
}
