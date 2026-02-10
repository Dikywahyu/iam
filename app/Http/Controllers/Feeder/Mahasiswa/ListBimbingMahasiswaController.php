<?php

namespace App\Http\Controllers\Feeder\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use App\Models\Feeder;
use App\Models\Feeder\Mahasiswa\ListBimbingMahasiswa;

class ListBimbingMahasiswaController extends Controller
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

    public function listbimbingmahasiswa()
    {
        set_time_limit(-1); // Bagus, agar script PHP tidak mati

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) return $tokenResult;

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        $limit = 500; // Tarik data per 500 baris
        $offset = 0;
        $continue = true;
        $totalSynced = 0;

        while ($continue) {
            try {
                // Kita gunakan timeout yang lebih panjang atau tetap 120 tapi datanya diperkecil (limit)
                $response = Http::timeout(60)->post($apiUrl, [
                    'act'   => 'GetListBimbingMahasiswa',
                    'token' => $token,
                    'limit' => $limit,
                    'offset' => $offset,
                    // 'filter' => "id_semester = '20232'" // Saran: Filter per semester agar lebih cepat
                ]);

                if ($response->successful()) {
                    $apiData = $response->json();
                    $data = $apiData['data'] ?? [];

                    if (count($data) > 0) {
                        foreach ($data as $detai) {
                            $uniqueKey = [
                                'id_bimbing_mahasiswa' => $detai['id_bimbing_mahasiswa'], // Ini sudah cukup unik di Feeder
                            ];

                            // Gunakan collect()->only() agar tidak kena error "Column not found" lagi
                            $allowedColumns = [
                                'id_aktivitas',
                                'judul',
                                'id_bimbing_mahasiswa',
                                'id_kategori_kegiatan',
                                'nama_kategori_kegiatan',
                                'id_dosen',
                                'nidn',
                                'nuptk',
                                'nama_dosen',
                                'pembimbing_ke',
                                'status_sync'
                            ];

                            $updateData = collect($detai)->only($allowedColumns)->toArray();

                            ListBimbingMahasiswa::updateOrCreate($uniqueKey, $updateData);
                        }

                        $totalSynced += count($data);
                        $offset += $limit; // Geser ke data selanjutnya
                    } else {
                        $continue = false; // Jika data kosong, berhenti
                    }
                } else {
                    return response()->json(['message' => 'Gagal pada offset ' . $offset], $response->status());
                }
            } catch (\Exception $e) {
                return response()->json(['message' => 'Timeout/Error: ' . $e->getMessage()], 504);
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
