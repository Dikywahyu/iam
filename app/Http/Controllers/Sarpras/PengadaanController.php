<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\Pengadaan;
use App\Models\Sarpras\AsetIndividual;
use App\Models\Sarpras\JenisBarang;
use App\Models\Sarpras\StokHabisPakai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\NewPengadaanRequest;
use App\Notifications\PengadaanStatusUpdated;
use Illuminate\Support\Facades\Notification;

class PengadaanController extends Controller
{
    // Akses hanya oleh Admin/Petugas Sarpras
    public function __construct()
    {
        // $this->middleware('can:manage-inventaris'); 
    }

    public function index(Request $request)
    { // 1. Ambil parameter DataTables dari request
        $start = $request->input('start', 0);
        $length = $request->input('length', 10); // Jumlah data per halaman
        $search = $request->input('search.value', ''); // Nilai pencarian global
        $draw = $request->input('draw', 1); // Nomor urut request DataTables

        // Ambil parameter sorting dari DataTables
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDirection = $request->input('order.0.dir', 'desc');

        // Kolom yang dapat diurutkan (sesuaikan dengan kolom di frontend DataTables Anda)
        $columns = [
            'id', // Kolom 0
            'jenis_barang_id', // Kolom 1
            'tanggal_pengadaan', // Kolom 2
            'jumlah', // Kolom 3
            // tambahkan kolom lain yang relevan...
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'tanggal_pengadaan'; // Default sorting

        // 2. Query Dasar: Eager load relasi dan urutkan
        // Kita tetap menggunakan 'latest()' dari query awal Anda, yang berarti order by created_at/tanggal_pengadaan DESC,
        // tetapi kita prioritaskan sorting dari DataTables.
        $query = Pengadaan::with('jenisBarang');

        // Terapkan sorting dari DataTables
        if ($orderColumn == 'jenis_barang_id') {
            // Jika mengurutkan berdasarkan nama barang (relasi), gunakan join/orderByRelasi (lebih kompleks)
            // Untuk sederhana: kita urutkan berdasarkan created_at atau tanggal_pengadaan (default)
            $query->orderBy('tanggal_pengadaan', $orderDirection);
        } else {
            $query->orderBy($orderColumn, $orderDirection);
        }

        // 3. Hitung total seluruh data sebelum filtering (UNFILTERED)
        $recordsTotal = Pengadaan::count();

        // 4. Terapkan filter Pencarian Global DataTables (jika ada)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('tanggal_pengadaan', 'like', '%' . $search . '%')
                    ->orWhere('jumlah', 'like', '%' . $search . '%');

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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_barang_hashid' => 'required',
            'nama_aset' => 'required',
            'tanggal_pengadaan' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'supplier' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $jenisBarang = JenisBarang::findByHashid($request->jenis_barang_hashid);
        if (!$jenisBarang) {
            return response()->json(['message' => 'Jenis Barang tidak valid.'], 422);
        }

        try {
            DB::transaction(function () use ($request, $jenisBarang) {

                // 1. Buat record Pengadaan
                $pengadaan = Pengadaan::create([
                    'jenis_barang_id' => $jenisBarang->id,
                    'nama_aset' => $request->nama_aset,
                    'tanggal_pengadaan' => $request->tanggal_pengadaan,
                    'jumlah' => $request->jumlah,
                    'harga_satuan' => $request->harga_satuan,
                    'supplier' => $request->supplier,
                    'status_pengadaan' => 'Pengajuan',
                    'user_id' => Auth::id(),
                ]);

                if ($pengadaan) {
                    // Ambil semua pengguna dengan permission 'Sarpras'
                    $usersWithPermission = User::permission('Sarpras')->get();

                    // Kirim notifikasi menggunakan objek Pengadaan yang baru dibuat
                    Notification::send($usersWithPermission, new NewPengadaanRequest($pengadaan));
                }
            });


            return response()->json(['message' => 'Pengadaan dan pencatatan aset berhasil.'], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal dalam transaksi Pengadaan.', 'error' => $e->getMessage()], 500);
        }
    }

    public function show(string $hashid)
    {
        $id = Pengadaan::decodeHashid($hashid);
        $pengadaan = Pengadaan::with('jenisBarang')->find($id);
        if (!$pengadaan) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        return response()->json($pengadaan, 200);
    }

    // Method update dan destroy untuk Pengadaan biasanya dibatasi, 
    // karena membatalkan Pengadaan berarti harus menghapus/mengubah status AsetIndividual yang sudah dibuat.
    // Jika Anda ingin mengizinkannya, pastikan menggunakan DB::transaction.

    public function update(Request $request, string $hashid)
    {

        $id = Pengadaan::decodeHashid($hashid);
        $pengadaan = Pengadaan::with('jenisBarang')->find($id);
        if (!$pengadaan) {
            return response()->json(['message' => 'Data Pengadaan tidak ditemukan.'], 404);
        }

        // 2. Validasi status baru
        $request->validate([
            'status_pengadaan' => ['required', Rule::in(['Pengajuan', 'Dibelanjakan', 'Ditolak', 'Selesai'])],
        ]);

        $newStatus = $request->status_pengadaan;
        $message = "Status pengadaan berhasil diubah menjadi: {$newStatus}";

        try {
            DB::transaction(function () use ($request, $pengadaan, $newStatus, &$message) {

                // 1. Update Status Pengadaan
                $pengadaan->status_pengadaan = $newStatus;

                // 2. Logika Wajib: Jika status Selesai, buat/tambah Aset/Stok
                if ($newStatus === 'Selesai') {

                    if ($pengadaan->aset_dibuat === 1) {
                        $message .= " (Catatan: Aset/Stok sudah pernah dicatat dari transaksi ini.)";
                        $pengadaan->save();
                        return;
                    }

                    $jenisBarang = $pengadaan->jenisBarang;

                    if ($jenisBarang->sifat_aset === 'Individual') {
                        // =============== A. LOGIKA UNTUK ASET INDIVIDUAL (NON-CONSUMABLE) ===============

                        for ($i = 1; $i <= $pengadaan->jumlah; $i++) {
                            // ... [Logika pembuatan kode unik dan AsetIndividual::create()] ...
                            $kodeJenis = substr($jenisBarang->nama_barang, 0, 3);
                            $urutan = str_pad($i, strlen((string)$pengadaan->jumlah), '0', STR_PAD_LEFT);
                            $kodeUnik = strtoupper($kodeJenis) . '-' . $pengadaan->id . '-' . $urutan;
                            $namaAsetIndividual = $pengadaan->nama_aset . ' Unit ' . $i;

                            AsetIndividual::create([
                                'jenis_barang_id' => $jenisBarang->id,
                                'nama_aset' => $namaAsetIndividual,
                                'kode_unik' => $kodeUnik,
                                'tanggal_perolehan' => $pengadaan->tanggal_pengadaan,
                                'kondisi' => 'Baik',
                                'status_aset' => 'Tersedia',
                            ]);
                        }
                        $message = "Pengadaan diselesaikan. Berhasil membuat {$pengadaan->jumlah} unit Aset Individual.";
                    } elseif ($jenisBarang->sifat_aset === 'Habis Pakai') {
                        // =============== B. LOGIKA UNTUK STOK HABIS PAKAI (CONSUMABLE) ===============

                        $stok = StokHabisPakai::firstOrCreate(
                            ['jenis_barang_id' => $jenisBarang->id],
                            ['kuantitas_tersedia' => 0, 'harga_rata_rata' => 0]
                        );

                        // Hitung harga total baru dan kuantitas baru
                        $totalLama = $stok->kuantitas_tersedia * $stok->harga_rata_rata;
                        $totalBaru = $pengadaan->jumlah * $pengadaan->harga_satuan;
                        $kuantitasTotal = $stok->kuantitas_tersedia + $pengadaan->jumlah;

                        // Hitung Harga Rata-rata Pembelian (Average Costing)
                        $hargaRataRataBaru = $kuantitasTotal > 0 ? ($totalLama + $totalBaru) / $kuantitasTotal : 0;

                        // Update Stok
                        $stok->update([
                            'kuantitas_tersedia' => $kuantitasTotal,
                            'harga_rata_rata' => $hargaRataRataBaru,
                        ]);

                        $message = "Pengadaan diselesaikan. Berhasil menambahkan {$pengadaan->jumlah} unit ke Stok Habis Pakai.";
                    }

                    // Tandai bahwa aset/stok telah dibuat/ditambahkan
                    $pengadaan->aset_dibuat = 1;
                }

                $pengadaan->save();
            });

            // A. Ambil pengguna dengan permission 'Sarpras'
            $sarprasUsers = User::permission('Sarpras')->get();

            // B. Ambil pengguna yang mengajukan (Requester)
            $requesterUser = null;
            if ($pengadaan->user) {
                // Filter agar pengaju tidak menerima notif ganda
                if (!$sarprasUsers->contains('id', $pengadaan->user->id)) {
                    $requesterUser = $pengadaan->user;
                }
            }
            $oldStatus = $pengadaan->status_pengadaan;

            // C. Gabungkan koleksi dan pastikan unik
            $usersToNotify = $sarprasUsers;
            if ($requesterUser) {
                $usersToNotify->push($requesterUser);
            }
            $usersToNotify = $usersToNotify->unique('id');

            // D. Kirim notifikasi
            if ($usersToNotify->isNotEmpty()) {
                Notification::send($usersToNotify, new PengadaanStatusUpdated($pengadaan, $oldStatus, $newStatus));
            }

            return response()->json(['message' => $message], 200);
        } catch (\Exception $e) {
            // Jika ada error dalam loop atau database transaction
            return response()->json(['message' => 'Gagal memperbarui status pengadaan atau membuat aset.', 'error' => $e->getMessage()], 500);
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
