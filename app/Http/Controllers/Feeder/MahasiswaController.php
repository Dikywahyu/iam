<?php

namespace App\Http\Controllers\Feeder;

use App\Models\Feeder;
use App\Models\Feeder\Mahasiswa;
use App\Models\Feeder\Nilai\{
    DetailNilaiPerkuliahanKelas,
    ListNilaiPerkuliahanKelas,
    ListSkalaNilaiProdi,
    RiwayatNilaiMahasiswa,
    RiwayatNilaiMahasiswaKomponenEvaluasi,
};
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


    public function getnilai()
    {

        $data = [
            'detail'    => $this->getdetailnilaiperkuliahankelas(),
            'list'      => $this->getlistnilaiperkuliahankelas(),
            'skala'     => $this->getlistskalanilaiprodi(),
            'riwayat'   => $this->getriwayatnilaimahasiswa(),
            'komponen'  => $this->getriwayatNilaimahasiswakomponenevaluasi()
        ];

        return response()->json([
            'error_code' => 0,
            'error_desc' => 'Success',
            'data' => $data
        ]);
    }


    public function getdetailnilaiperkuliahankelas()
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
                'act' => 'GetDetailNilaiPerkuliahanKelas',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_prodi' => $detai['id_prodi'],
                            'id_semester' => $detai['id_semester'],
                            'id_matkul' => $detai['id_matkul'],
                            'id_kelas_kuliah' => $detai['id_kelas_kuliah'],
                            'id_registrasi_mahasiswa' => $detai['id_registrasi_mahasiswa'],
                            'id_mahasiswa' => $detai['id_mahasiswa'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        DetailNilaiPerkuliahanKelas::updateOrCreate($uniqueKey, $updateData);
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


    public function getlistnilaiperkuliahankelas()
    {
        set_time_limit(-1);

        $tokenResult = $this->gettoken();

        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        try {
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetListNilaiPerkuliahanKelas',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        // Fungsi pembantu untuk konversi format
                        $formatDate = function ($date) {
                            return !empty($date) ? Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d') : null;
                        };

                        // Konversi kolom-kolom tanggal yang bermasalah
                        $detai['tgl_mulai_koas']   = $formatDate($detai['tgl_mulai_koas'] ?? null);
                        $detai['tgl_selesai_koas'] = $formatDate($detai['tgl_selesai_koas'] ?? null);
                        $detai['tgl_create']       = $formatDate($detai['tgl_create'] ?? null);

                        $uniqueKey = [
                            'id_kelas_kuliah' => $detai['id_kelas_kuliah'],
                            'id_matkul' => $detai['id_matkul'],
                            'id_mou' => $detai['id_mou'],
                            'id_kls_pditt' => $detai['id_kls_pditt'],
                            'id_sms' => $detai['id_sms'],
                            'id_smt' => $detai['id_smt'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        ListNilaiPerkuliahanKelas::updateOrCreate($uniqueKey, $updateData);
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


    public function getlistskalanilaiprodi()
    {
        set_time_limit(-1);

        $tokenResult = $this->gettoken();

        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        try {
            $response = Http::timeout(28)->post($apiUrl, [
                'act' => 'GetListSkalaNilaiProdi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_bobot_nilai' => $detai['id_bobot_nilai'],
                            'id_prodi' => $detai['id_prodi'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        ListSkalaNilaiProdi::updateOrCreate($uniqueKey, $updateData);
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


    public function getriwayatNilaimahasiswakomponenevaluasi()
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
                'act' => 'GetRiwayatNilaiMahasiswaKomponenEvaluasi',
                'token' => $token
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
                        RiwayatNilaiMahasiswaKomponenEvaluasi::updateOrCreate($uniqueKey, $updateData);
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
                    $errorMessage = 'API GetListMahasiswa gagal pada offset ' . $offset . '. Status: ' . $statusCode . '. Body: ' . $response->body();
                    return response()->json(['message' => $errorMessage], $statusCode);
                }
            } catch (\Illuminate\Http\Client\RequestException $e) {
                // Tangani koneksi atau timeout spesifik untuk chunk ini
                $timeoutMessage = 'Gagal koneksi atau timeout saat meminta data pada offset ' . $offset . ': ' . $e->getMessage();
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
        $periodes = Mahasiswa::with('periode')
            ->select('id_periode')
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
