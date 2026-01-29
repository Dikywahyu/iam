<?php

namespace App\Http\Controllers\Feeder;

use App\Models\Feeder;
use App\Models\Feeder\ProfilPT;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class ProfilPTController extends Controller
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

    public function profilpt()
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
            // 2. Lakukan permintaan GetProfilPT
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetProfilPT',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {

                        // Kolom yang menyebabkan error: tanggal_sk_pendirian
                        if (isset($detai['tanggal_sk_pendirian'])) {
                            // Gunakan Carbon untuk mem-parsing format ISO 8601 (dengan T dan Z)
                            // Kemudian format ulang menjadi YYYY-MM-DD yang diterima MySQL DATE.
                            try {
                                $detai['tanggal_sk_pendirian'] = Carbon::parse($detai['tanggal_sk_pendirian'])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $detai['tanggal_sk_pendirian'] = null; // Set ke null jika parsing gagal
                            }
                        }

                        // Kolom lain yang mungkin bermasalah (tanggal_izin_operasional)
                        if (isset($detai['tanggal_izin_operasional'])) {
                            try {
                                $detai['tanggal_izin_operasional'] = Carbon::parse($detai['tanggal_izin_operasional'])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $detai['tanggal_izin_operasional'] = null;
                            }
                        }

                        $uniqueKey = ['id_perguruan_tinggi' => $detai['id_perguruan_tinggi']];

                        // Jika Anda tidak ingin menggunakan $detai secara langsung (untuk keamanan)
                        $updateData = array_merge($uniqueKey, $detai);
                        ProfilPT::updateOrCreate($uniqueKey, $updateData);
                    }
                    return response()->json($apiData, 200);
                }

                // Jika API sukses tapi data kosong/format tidak sesuai
                return response()->json(['message' => 'Data Profil PT tidak ditemukan dalam respons API.'], 500);
            } else {
                $statusCode = $response->status();
                $errorMessage = 'API GetProfilPT gagal. Body: ' . $response->body();
                return response()->json(['message' => $errorMessage], $statusCode);
            }
        } catch (RequestException $e) {
            $timeoutMessage = 'Gagal koneksi atau timeout saat meminta data: ' . $e->getMessage();
            return response()->json(['message' => $timeoutMessage], 504);
        }
    }

    public function index()
    {
        $feeders = ProfilPT::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }
}
