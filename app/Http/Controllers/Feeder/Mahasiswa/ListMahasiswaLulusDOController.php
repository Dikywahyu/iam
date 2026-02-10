<?php

namespace App\Http\Controllers\Feeder\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use App\Models\Feeder;
use App\Models\Feeder\Mahasiswa\ListMahasiswaLulusDO;

class ListMahasiswaLulusDOController extends Controller
{


    private function gettoken()
    {
        set_time_limit(-1);

        // Cari Feeder pertama yang aktif
        $feeder = Feeder::where('is_active', 1)->first();

        if (!$feeder) {
            // Jika tidak ditemukan, kembalikan respons error
            return response()->json(['message' => 'Konfigurasi feeder aktif tidak ditemukan.'], 404);
        }

        $apiUrl = $feeder->url;
        // Menggunakan Accessor dari Model untuk mendapatkan password PLAIN TEXT
        $apiPassword = $feeder->api_password;

        if (empty($apiPassword)) {
            return response()->json(['message' => 'Password API gagal didekripsi atau kosong.'], 500);
        }

        try {
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetToken',
                'username' => $feeder->username,
                'password' => $apiPassword
            ]);

            if ($response->successful()) {
                $tokenData = $response->json();

                // Pastikan token benar-benar ada di dalam respons
                if (isset($tokenData['data']['token'])) {
                    // KOREKSI UTAMA: Mengembalikan array data yang diperlukan, BUKAN response()->json
                    return [
                        'apiUrl' => $apiUrl,
                        'token' => $tokenData['data']['token'],
                    ];
                } else {
                    $errorMessage = $tokenData['error_desc'] ?? 'Token tidak ditemukan dalam respons API Feeder.';
                    return response()->json(['message' => $errorMessage], 500);
                }
            } else {
                $statusCode = $response->status();
                $errorMessage = 'API Token gagal. Status: ' . $statusCode . ' Body: ' . $response->body();
                return response()->json(['message' => $errorMessage], $statusCode);
            }
        } catch (RequestException $e) {
            $timeoutMessage = 'Gagal koneksi atau timeout saat mendapatkan token: ' . $e->getMessage();
            return response()->json(['message' => $timeoutMessage], 504);
        }
    }

    public function listmahasiswalulusdo()
    {
        // 1. Hilangkan batas waktu eksekusi PHP
        set_time_limit(-1);

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        // 2. Konfigurasi Paging
        $limit = 200; // Ukuran chunk aman untuk menghindari timeout
        $offset = 0;
        $continue = true;
        $totalSynced = 0;

        while ($continue) {
            try {
                // 3. Request ke API Feeder dengan Timeout panjang (300 detik)
                $response = Http::timeout(300)->post($apiUrl, [
                    'act'    => 'GetListMahasiswaLulusDO',
                    'token'  => $token,
                    'limit'  => $limit,
                    'offset' => $offset
                ]);

                if ($response->successful()) {
                    $apiData = $response->json();

                    // Cek jika ada error internal dari Feeder
                    if (isset($apiData['error_code']) && $apiData['error_code'] != 0) {
                        return response()->json(['message' => 'Feeder Error: ' . $apiData['error_desc']], 500);
                    }

                    $data = $apiData['data'] ?? [];

                    if (count($data) > 0) {
                        foreach ($data as $detail) {
                            // Pastikan ID utama tidak kosong
                            if (!empty($detail['id_registrasi_mahasiswa'])) {

                                // 4. Tentukan Unique Key (Biasanya id_registrasi_mahasiswa sudah cukup unik)
                                $uniqueKey = [
                                    'id_registrasi_mahasiswa' => $detail['id_registrasi_mahasiswa'],
                                    'id_mahasiswa' => $detail['id_mahasiswa'],
                                    'id_perguruan_tinggi' => $detail['id_perguruan_tinggi'],
                                    'id_prodi' => $detail['id_prodi'],
                                    'id_jenis_keluar' => $detail['id_jenis_keluar'],
                                    'id_periode_keluar' => $detail['id_periode_keluar'],
                                    'id_jns_daftar' => $detail['id_jns_daftar'],
                                    'id_jalur_masuk' => $detail['id_jalur_masuk'],
                                    'id_pembiayaan' => $detail['id_pembiayaan'],

                                ];

                                // 5. Filter kolom agar tidak kena error "Unknown Column"
                                // Daftar kolom disesuaikan dengan Migration Modul 14 yang kita buat
                                $allowedColumns = [
                                    'id_registrasi_mahasiswa',
                                    'id_mahasiswa',
                                    'id_perguruan_tinggi',
                                    'id_prodi',
                                    'nim',
                                    'nama_mahasiswa',
                                    'nama_program_studi',
                                    'angkatan',
                                    'id_jenis_keluar',
                                    'nama_jenis_keluar',
                                    'tanggal_keluar',
                                    'id_periode_keluar',
                                    'no_seri_ijazah',
                                    'sk_yudisium',
                                    'tgl_sk_yudisium',
                                    'keterangan',
                                    'ipk',
                                    'id_jns_daftar',
                                    'id_jalur_masuk',
                                    'id_pembiayaan',
                                    'status_sync',
                                ];

                                // Hanya ambil data yang ada di daftar kolom tabel kita
                                $updateData = collect($detail)->only($allowedColumns)->toArray();

                                ListMahasiswaLulusDO::updateOrCreate($uniqueKey, $updateData);
                            }
                        }

                        $totalSynced += count($data);
                        $offset += $limit;

                        // Jeda sejenak untuk memberi nafas pada server
                        sleep(1);
                    } else {
                        $continue = false; // Berhenti jika data sudah habis
                    }
                } else {
                    return response()->json([
                        'message' => 'Gagal mengambil data pada offset ' . $offset,
                        'error'   => $response->body()
                    ], $response->status());
                }
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Timeout atau kesalahan koneksi: ' . $e->getMessage(),
                    'last_offset' => $offset
                ], 504);
            }
        }


        return response()->json([
            'error_code' => $response['error_code'],
            'status' => 'success',
            'message' => "Berhasil sinkronisasi $totalSynced data kelas kuliah.",
            'total' => $totalSynced
        ], 200);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
