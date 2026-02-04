<?php

namespace App\Http\Controllers\Feeder\Nilai;


use App\Models\Feeder;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\RequestException;
use App\Models\Feeder\Nilai\RiwayatNilaiMahasiswa;

class RiwayatNilaiMahasiswaController extends Controller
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

    public function getriwayatnilaimahasiswa()
    {
        set_time_limit(-1);

        $tokenResult = $this->gettoken();

        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        try {
            $response = Http::timeout(60)->post($apiUrl, [
                'act' => 'GetRiwayatNilaiMahasiswa',
                'token' => $token,
                // 'filter' => "id_periode like '20221'",
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_registrasi_mahasiswa' => $detai['id_registrasi_mahasiswa'],
                            'id_prodi' => $detai['id_prodi'],
                            'id_periode' => $detai['id_periode'],
                            'id_matkul' => $detai['id_matkul'],
                            'id_kelas' => $detai['id_kelas'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatNilaiMahasiswa::updateOrCreate($uniqueKey, $updateData);
                    }
                    return response()->json($apiData, 200);
                }

                // Jika API sukses tapi data kosong/format tidak sesuai
                return response()->json(['message' => 'Data Detail Nilai Perkuliahan Kelas tidak ditemukan dalam respons API.'], 500);
            } else {
                $statusCode = $response->status();
                $errorMessage = 'API GetProdi gagal. Body: ' . $response->body();
                return response()->json(['message' => $errorMessage], $statusCode);
            }
        } catch (RequestException $e) {
            $timeoutMessage = 'Gagal koneksi atau timeout saat meminta data: ' . $e->getMessage();
            return response()->json(['message' => $timeoutMessage], 504);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = RiwayatNilaiMahasiswa::with('prodi')->orderBy('nama_mata_kuliah', 'asc');

        $periodes = RiwayatNilaiMahasiswa::select('id_periode')
            ->distinct()
            ->orderBy('id_periode', 'desc')
            ->get();

        if ($request->filled('id_periode') && $request->id_periode != '') {
            $query->where('id_periode', $request->id_periode);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
            'periodes' => $periodes,
        ]);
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
