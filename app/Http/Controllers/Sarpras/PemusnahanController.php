<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Models\Sarpras\Pemusnahan;
use App\Models\Sarpras\AsetIndividual;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewPemusnahanRequest; // <-- TAMBAHKAN INI
use App\Notifications\PemusnahanConfirmed; // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Notification; // <-- TAMBAHKAN INI
use App\Models\User; // <-- TAMBAHKAN INI (Asumsi model User berada di App\Models\User)

class PemusnahanController extends Controller
{
    // Akses hanya oleh Admin/Petugas Sarpras
    public function __construct()
    {
        // $this->middleware('can:manage-inventaris'); 
    }

    public function index(Request $request)
    { // 1. Ambil parameter DataTables dari request
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        $search = $request->input('search.value', '');
        $draw = $request->input('draw', 1);

        // Ambil parameter sorting
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderDirection = $request->input('order.0.dir', 'desc');

        // Kolom yang dapat diurutkan (SESUAIKAN DENGAN FRONTEND ANDA)
        $columns = [
            'id', // Kolom 0
            'tanggal_pemusnahan', // Kolom 1
            'aset_individual_id', // Kolom 2 (kode unik aset, relasi)
            'keterangan', // Kolom 3
            // tambahkan kolom lain yang relevan...
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? 'tanggal_pemusnahan';


        // 2. Query Dasar: Nested Eager load dan sorting default
        // Gunakan with(['asetIndividual.jenisBarang']) untuk memuat relasi
        $query = Pemusnahan::with('asetIndividual.jenisBarang');

        // Terapkan sorting dari DataTables
        if ($orderColumn == 'aset_individual_id') {
            // Jika mengurutkan berdasarkan relasi, kita urutkan berdasarkan created_at/tanggal_pemusnahan (default)
            $query->orderBy('tanggal_pemusnahan', $orderDirection);
        } else {
            $query->orderBy($orderColumn, $orderDirection);
        }

        // 3. Hitung total seluruh data sebelum filtering (UNFILTERED)
        $recordsTotal = Pemusnahan::count();

        // 4. Terapkan filter Pencarian Global DataTables (jika ada)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('tanggal_pemusnahan', 'like', '%' . $search . '%')
                    ->orWhere('keterangan', 'like', '%' . $search . '%');

                // Pencarian di relasi AsetIndividual (contoh: kode_unik)
                $q->orWhereHas('asetIndividual', function ($qAset) use ($search) {
                    $qAset->where('kode_unik', 'like', '%' . $search . '%');
                });

                // Opsional: Pencarian di relasi JenisBarang melalui AsetIndividual
                // Ini akan sangat kompleks dan mungkin tidak efisien jika tidak menggunakan JOIN
                // Contohnya jika ingin mencari nama_barang:
                // $q->orWhereHas('asetIndividual.jenisBarang', function ($qJenis) use ($search) {
                //     $qJenis->where('nama_barang', 'like', '%' . $search . '%');
                // });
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
        // ... (Validasi dan Cek Aset/Status tetap sama) ...
        $validator = Validator::make($request->all(), [
            'aset_individual_hashid' => 'required',
            'tanggal_pemusnahan' => 'required|date',
            'alasan' => 'required|string',
            'dokumen_pendukung' => 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $aset = AsetIndividual::findByHashid($request->aset_individual_hashid);
        if (!$aset) {
            return response()->json(['message' => 'Aset tidak valid.'], 422);
        }

        if (
            $aset->status_aset == 'Musnah' ||
            $aset->status_aset == 'Dipinjam' ||
            $aset->status_aset == 'Pengajuan Pemusnahan'
        ) {
            return response()->json(['message' => 'Status aset tidak memenuhi syarat untuk dimusnahkan. Status: ' . $aset->status_aset], 422);
        }

        $publicPath = null;
        $fullFilePath = null; // Variabel baru untuk menyimpan path LENGKAP di folder public (untuk rollback)

        try {
            // 4. Penanganan File Upload (Menggunakan move ke public_path)
            if ($request->hasFile('dokumen_pendukung')) {
                $file = $request->file('dokumen_pendukung');

                // --- PERBAIKAN LOGIKA NAMA FILE ---
                $extension = $file->getClientOriginalExtension();
                // Gunakan kombinasi time() dan Str::random() agar lebih unik dan aman
                $fileName = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $extension;
                // ------------------------------------

                $directory = 'uploads/berkas/pemusnahan';

                // Pindahkan file ke direktori public (Metode PHP Dasar)
                // PASTIKAN folder public/uploads/berkas/pemusnahan sudah ADA dan memiliki izin tulis (775 atau 777)
                $file->move(public_path($directory), $fileName);

                // Path yang akan disimpan di DB (relatif dari public/)
                $publicPath = $directory . '/' . $fileName;

                // Path lengkap untuk Rollback
                $fullFilePath = public_path($publicPath);
            }

            // 5. Transaksi Database (Atomic)
            DB::transaction(function () use ($request, $aset, $publicPath) {

                // 5a. Buat record Pemusnahan
                $pemusnahan = Pemusnahan::create([
                    'aset_individual_id' => $aset->id,
                    'tanggal_pemusnahan' => $request->tanggal_pemusnahan,
                    'alasan' => $request->alasan,
                    'user_id' => Auth::id(),
                    'dokumen_pendukung' => $publicPath, // Path di folder public
                ]);

                // 5b. Update status aset menjadi Pengajuan Pemusnahan
                $aset->update(['status_aset' => 'Pengajuan Pemusnahan']);

                $usersWithPermission = User::permission('Sarpras')->get();
                Notification::send($usersWithPermission, new NewPemusnahanRequest($pemusnahan));
            });

            return response()->json(['message' => 'Pemusnahan aset berhasil dicatat. Status aset diubah menjadi Pengajuan Pemusnahan.'], 201);
        } catch (\Exception $e) {

            // 6. Rollback File (Jika DB Gagal)
            if ($fullFilePath && File::exists($fullFilePath)) {
                // Hapus file dari folder public menggunakan Facade File
                File::delete($fullFilePath);
            }

            return response()->json(['message' => 'Gagal dalam transaksi Pemusnahan. Error: ' . $e->getMessage()], 500);
        }
    }

    public function show(string $hashid)
    {
        $id = Pemusnahan::decodeHashid($hashid);
        $pemusnahan = Pemusnahan::with('asetIndividual.jenisBarang')->find($id);
        if (!$pemusnahan) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        return response()->json($pemusnahan, 200);
    }

    public function confirmDestroy(string $hashid)
    {
        // 1. Ambil ID dari Hashid
        $id = Pemusnahan::decodeHashid($hashid);
        $pemusnahan = Pemusnahan::with('asetIndividual')->find($id);

        if (!$pemusnahan) {
            return response()->json(['message' => 'Data Pemusnahan tidak ditemukan.'], 404);
        }

        $aset = $pemusnahan->asetIndividual;

        // 2. Cek Status Aset
        if (!$aset) {
            return response()->json(['message' => 'Aset Individual tidak ditemukan.'], 404);
        }

        if ($aset->status_aset !== 'Pengajuan Pemusnahan') {
            return response()->json([
                'message' => 'Aset tidak dalam status Pengajuan Pemusnahan. Status saat ini: ' . $aset->status_aset
            ], 422);
        }

        // 3. Lakukan Transaksi (Atomic)
        try {
            DB::transaction(function () use ($aset, $pemusnahan) {

                // Ubah status aset menjadi Musnah
                $aset->update(['status_aset' => 'Musnah']);

                // --- BAGIAN NOTIFIKASI BARU UNTUK KONFIRMASI ---

                // A. Ambil pengguna dengan permission 'Sarpras'
                // Pastikan Anda menggunakan model User yang benar dan package Spatie
                $sarprasUsers = User::permission('Sarpras')->get();

                // B. Ambil pengguna yang mengajukan pemusnahan
                // Pastikan pengaju ada dan tidak termasuk dalam SarprasUsers (hindari duplikasi)
                $requesterUser = null;
                if ($pemusnahan->user) {
                    // Filter agar tidak mengirim notif dua kali jika pengaju juga punya permission Sarpras
                    if (!$sarprasUsers->contains('id', $pemusnahan->user->id)) {
                        $requesterUser = $pemusnahan->user;
                    }
                }

                // C. Gabungkan koleksi (gunakan merge jika ada user pengaju)
                $usersToNotify = $sarprasUsers;
                if ($requesterUser) {
                    // Karena $sarprasUsers adalah Collection, kita bisa menggunakan push dan unique()
                    $usersToNotify->push($requesterUser);
                }
                // Pastikan koleksi unik jika ada kemungkinan duplikasi
                $usersToNotify = $usersToNotify->unique('id');

                // D. Kirim notifikasi
                if ($usersToNotify->isNotEmpty()) {
                    Notification::send($usersToNotify, new PemusnahanConfirmed($pemusnahan));
                }

                // ---------------------------------------------
            });

            return response()->json([
                'message' => 'Konfirmasi pemusnahan berhasil. Status aset ' . $aset->kode_unik . ' berhasil diubah menjadi Musnah.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal dalam transaksi konfirmasi pemusnahan. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // ... method update dan destroy biasanya dibatasi karena ini adalah transaksi final ...
}
