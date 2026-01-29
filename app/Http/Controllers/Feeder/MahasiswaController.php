<?php

namespace App\Http\Controllers\Feeder;

use App\Models\Feeder;
use App\Models\Feeder\Mahasiswa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class MahasiswaController extends Controller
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

    public function getmahasiswa()
    {
        set_time_limit(-1);

        // 1. Panggil gettoken() dan tangani jika hasilnya adalah response (error)
        $tokenResult = $this->gettoken();
        $getlistmahasiswa = $this->getlistmahasiswa();

        // Cek jika gettoken mengembalikan JsonResponse (berarti ada error)
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult; // Langsung kembalikan error dari gettoken
        }

        // Sekarang $tokenResult adalah array ['apiUrl', 'token']
        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        try {
            // 2. Lakukan permintaan GetProdi
            $response = Http::timeout(60)->post($apiUrl, [
                'act' => 'GetBiodataMahasiswa',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_mahasiswa' => $detai['id_mahasiswa']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Mahasiswa::updateOrCreate($uniqueKey, $updateData);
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

    public function getlistmahasiswa()
    {
        set_time_limit(-1); // Tetap pertahankan ini untuk PHP, meskipun Queue lebih baik.
    
        // 1. Panggil gettoken()
        $tokenResult = $this->gettoken();
    
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }
    
        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];
    
        // --- Pengaturan Pagination ---
        $pageSize = 500; // Jumlah data per permintaan (dapat disesuaikan)
        $offset = 0;
        $totalRecordsProcessed = 0;
        
        // Mulai loop untuk pengambilan data berulang
        while (true) {
            try {
                // 2. Lakukan permintaan GetListMahasiswa dengan LIMIT dan OFFSET
                $response = \Illuminate\Support\Facades\Http::timeout(60)->post($apiUrl, [
                    'act' => 'GetListMahasiswa',
                    'token' => $token,
                    // Tambahkan parameter pagination
                    'limit' => $pageSize,
                    'offset' => $offset 
                ]);
    
                if ($response->successful()) {
                    $apiData = $response->json();
                    
                    // Pastikan format data valid
                    if (!isset($apiData['data']) || !is_array($apiData['data'])) {
                        // Berhenti jika tidak ada data pada halaman ini
                        break; 
                    }
    
                    $chunkData = $apiData['data'];
                    $count = count($chunkData);
    
                    // Proses Penyimpanan/Update Data
                    foreach ($chunkData as $detail) {
                        $uniqueKey = ['id_mahasiswa' => $detail['id_mahasiswa']];
                        $updateData = array_merge($uniqueKey, $detail);
                        // Sesuaikan model jika Mahasiswa diganti
                        Mahasiswa::updateOrCreate($uniqueKey, $updateData); 
                    }
                    
                    $totalRecordsProcessed += $count;
    
                    // Cek kondisi penghentian loop
                    if ($count < $pageSize) {
                        // Jika data yang diterima kurang dari batas yang diminta, berarti ini adalah halaman terakhir.
                        break; 
                    }
                    
                    // Lanjut ke offset berikutnya
                    $offset += $pageSize; 
                    
                } else {
                    // Tangani kegagalan API
                    $statusCode = $response->status();
                    $errorMessage = 'API GetListMahasiswa gagal pada offset '.$offset.'. Status: '.$statusCode.'. Body: '.$response->body();
                    return response()->json(['message' => $errorMessage], $statusCode);
                }
            } catch (\Illuminate\Http\Client\RequestException $e) {
                 // Tangani koneksi atau timeout spesifik untuk chunk ini
                 $timeoutMessage = 'Gagal koneksi atau timeout saat meminta data pada offset '.$offset.': ' . $e->getMessage();
                 return response()->json(['message' => $timeoutMessage], 504);
            }
        }
    
        return response()->json([
            'message' => 'Sinkronisasi daftar mahasiswa berhasil diselesaikan.',
            'total_data_diproses' => $totalRecordsProcessed
        ], 200);
    }


    public function index(Request $request)
    {
        $query = Mahasiswa::with('prodi')->orderBy('nipd', 'asc');
        $periodes = Mahasiswa::select('id_periode')
            ->distinct()
            ->orderBy('id_periode', 'desc')
            ->get();

        if ($request->filled('id_status_mahasiswa') && $request->id_status_mahasiswa != '') {
            $query->where('id_status_mahasiswa', $request->id_status_mahasiswa);
        }

        if ($request->filled('id_prodi') && $request->id_prodi != '') {
            $query->where('id_prodi', $request->id_prodi);
        }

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
}
