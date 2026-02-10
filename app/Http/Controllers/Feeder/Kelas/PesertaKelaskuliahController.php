<?php

namespace App\Http\Controllers\Feeder\Kelas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use App\Models\Feeder;
use App\Models\Feeder\Kelas\PesertaKelaskuliah;

class PesertaKelaskuliahController extends Controller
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

    public function peserkelaskuliah()
    {
        // Hindari script PHP mati karena data sangat banyak
        set_time_limit(-1);

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        // Gunakan limit kecil (100-200) karena data peserta kelas sangat masif
        $limit = 200;
        $offset = 0;
        $continue = true;
        $totalSynced = 0;

        while ($continue) {
            try {
                $response = Http::timeout(300)->post($apiUrl, [
                    'act'    => 'GetPesertaKelasKuliah',
                    'token'  => $token,
                    'limit'  => $limit,
                    'offset' => $offset
                    // 'filter' => "id_semester = '20242'" // Sangat disarankan filter per semester
                ]);

                if ($response->successful()) {
                    $apiData = $response->json();

                    if (isset($apiData['error_code']) && $apiData['error_code'] != 0) {
                        return response()->json(['message' => 'Feeder Error: ' . $apiData['error_desc']], 500);
                    }

                    $data = $apiData['data'] ?? [];

                    if (count($data) > 0) {
                        foreach ($data as $detail) {
                            // 1. Unique Key: Kombinasi Kelas dan Registrasi Mahasiswa
                            $uniqueKey = [
                                'id_kelas_kuliah'         => $detail['id_kelas_kuliah'],
                                'id_registrasi_mahasiswa' => $detail['id_registrasi_mahasiswa']
                            ];

                            // 2. Safe Mapping: Sesuaikan dengan migrasi Modul 6
                            $allowedColumns = [
                                'id_kelas_kuliah',
                                'nama_kelas_kuliah',
                                'id_registrasi_mahasiswa',
                                'id_mahasiswa',
                                'id_matkul',
                                'kode_mata_kuliah',
                                'nama_mata_kuliah',
                                'id_prodi',
                                'nama_program_studi',
                                'id_semester',
                                'nama_semester_aktif',
                                'nim',
                                'nama_mahasiswa',
                                'angkatan',
                                'status_sync'
                            ];

                            // Filter hanya kolom yang ada di database lokal
                            $updateData = collect($detail)->only($allowedColumns)->toArray();

                            \App\Models\Feeder\Kelas\PesertaKelaskuliah::updateOrCreate($uniqueKey, $updateData);
                        }

                        $totalSynced += count($data);
                        $offset += $limit;

                        // Jeda agar server Feeder tetap stabil merespons
                        sleep(1);
                    } else {
                        $continue = false;
                    }
                } else {
                    return response()->json(['message' => 'Gagal pada offset ' . $offset], $response->status());
                }
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Terjadi kendala koneksi: ' . $e->getMessage(),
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
