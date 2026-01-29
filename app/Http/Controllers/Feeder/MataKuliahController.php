<?php

namespace App\Http\Controllers\Feeder;


use App\Models\Feeder;
use App\Models\Feeder\Kurikulum;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class MataKuliahController extends Controller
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

    public function getkurikulum()
    {
        set_time_limit(-1);

        // 1. Panggil gettoken() dan tangani jika hasilnya adalah response (error)
        $tokenResult = $this->gettoken();

        // Cek jika gettoken mengembalikan JsonResponse (berarti ada error)
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult; // Langsung kembalikan error dari gettoken
        }

        // Sekarang $tokenResult adalah array ['apiUrl', 'token']
        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        try {
            // 2. Lakukan permintaan GetProdi
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetKurikulum',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_kurikulum' => $detai['id_kurikulum']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Kurikulum::updateOrCreate($uniqueKey, $updateData);
                    }
                    return response()->json($apiData, 200);
                }

                // Jika API sukses tapi data kosong/format tidak sesuai
                return response()->json(['message' => 'Data Profil PT tidak ditemukan dalam respons API.'], 500);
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



    public function index(Request $request)
    {
        $query = Kurikulum::orderBy('nama_kurikulum', 'asc');
        $periodes = Kurikulum::select('id_semester', 'semester_mulai_berlaku')
            ->distinct()
            ->orderBy('id_semester', 'desc')
            ->get();


        if ($request->filled('id_prodi') && $request->id_prodi != '') {
            $query->where('id_prodi', $request->id_prodi);
        }

        if ($request->filled('id_semester') && $request->id_semester != '') {
            $query->where('id_semester', $request->id_semester);
        }


        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
            'periodes' => $periodes,
        ]);
    }
}
