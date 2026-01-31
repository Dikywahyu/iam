<?php

namespace App\Http\Controllers\Feeder;

use App\Models\Feeder;
use App\Models\Feeder\Referensi\{
    Agama,
    AlatTransportasi,
    Allprodi,
    Allpt,
    BentukPendidikan,
    IkatanKerjaSdm,
    Jabfung,
    JalurMasuk,
    JenisEvaluasi,
    JenisKeluar,
    JenisPendaftaran,
    JenisPrestasi,
    JenisSertifikasi,
    JenisSms,
    JenisSubstansi,
    JenisTinggal,
    JenjangPendidikan,
    KategoriKegiatan,
    KebutuhanKhusus,
    LembagaPangkat,
    LevelWilayah,
    Negara,
    PangkatGolongan,
    Pekerjaan,
    Pembiayaan,
    Penghasilan,
    Periode,
    Semester,
    StatusKeaktifanPegawai,
    StatusKepegawaian,
    StatusMahasiswa,
    TahunAjar,
    TingkatPrestasi,
    Wilayah
};
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\RequestException;
use Throwable;

class ReferensiController extends Controller
{
    public function showgetagama()
    {
        $Agama = Agama::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Agama,
        ]);
    }
    public function showalattransportasi()
    {
        $AlatTransportasi = AlatTransportasi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $AlatTransportasi,
        ]);
    }
    public function showallprodi()
    {
        $Allprodi = Allprodi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Allprodi,
        ]);
    }
    public function showallpt()
    {
        $Allpt = Allpt::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Allpt,
        ]);
    }
    public function showbentukpendidikan()
    {
        $BentukPendidikan = BentukPendidikan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $BentukPendidikan,
        ]);
    }
    public function showikatankerjasdm()
    {
        $IkatanKerjaSdm = IkatanKerjaSdm::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $IkatanKerjaSdm,
        ]);
    }
    public function showjabfung()
    {
        $Jabfung = Jabfung::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Jabfung,
        ]);
    }
    public function showjalurmasuk()
    {
        $JalurMasuk = JalurMasuk::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JalurMasuk,
        ]);
    }
    public function showjenisevaluasi()
    {
        $JenisEvaluasi = JenisEvaluasi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisEvaluasi,
        ]);
    }
    public function showjeniskeluar()
    {
        $JenisKeluar = JenisKeluar::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisKeluar,
        ]);
    }
    public function showjenispendaftaran()
    {
        $JenisPendaftaran = JenisPendaftaran::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisPendaftaran,
        ]);
    }
    public function showjenisprestasi()
    {
        $JenisPrestasi = JenisPrestasi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisPrestasi,
        ]);
    }
    public function showjenissertifikasi()
    {
        $JenisSertifikasi = JenisSertifikasi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisSertifikasi,
        ]);
    }
    public function showjenissms()
    {
        $JenisSms = JenisSms::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisSms,
        ]);
    }
    public function showjenissubstansi()
    {
        $JenisSubstansi = JenisSubstansi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisSubstansi,
        ]);
    }
    public function showjenistinggal()
    {
        $JenisTinggal = JenisTinggal::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenisTinggal,
        ]);
    }
    public function showjenjangpendidikan()
    {
        $JenjangPendidikan = JenjangPendidikan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $JenjangPendidikan,
        ]);
    }
    public function showkategorikegiatan()
    {
        $KategoriKegiatan = KategoriKegiatan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $KategoriKegiatan,
        ]);
    }
    public function showkebutuhankhusus()
    {
        $KebutuhanKhusus = KebutuhanKhusus::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $KebutuhanKhusus,
        ]);
    }
    public function showlembagapangkat()
    {
        $LembagaPangkat = LembagaPangkat::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $LembagaPangkat,
        ]);
    }
    public function showlevelwilayah()
    {
        $LevelWilayah = LevelWilayah::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $LevelWilayah,
        ]);
    }
    public function shownegara()
    {
        $Negara = Negara::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Negara,
        ]);
    }
    public function showpangkatgolongan()
    {
        $PangkatGolongan = PangkatGolongan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $PangkatGolongan,
        ]);
    }
    public function showpekerjaan()
    {
        $Pekerjaan = Pekerjaan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Pekerjaan,
        ]);
    }
    public function showpembiayaan()
    {
        $Pembiayaan = Pembiayaan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Pembiayaan,
        ]);
    }
    public function showpenghasilan()
    {
        $Penghasilan = Penghasilan::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Penghasilan,
        ]);
    }
    public function showperiode()
    {
        $Periode = Periode::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Periode,
        ]);
    }
    public function showsemester()
    {
        $Semester = Semester::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Semester,
        ]);
    }
    public function showstatuskeaktifanpegawai()
    {
        $StatusKeaktifanPegawai = StatusKeaktifanPegawai::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $StatusKeaktifanPegawai,
        ]);
    }
    public function showstatuskepegawaian()
    {
        $StatusKepegawaian = StatusKepegawaian::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $StatusKepegawaian,
        ]);
    }
    public function showstatusmahasiswa()
    {
        $StatusMahasiswa = StatusMahasiswa::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $StatusMahasiswa,
        ]);
    }
    public function showtahunajar()
    {
        $TahunAjar = TahunAjar::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $TahunAjar,
        ]);
    }
    public function showtingkatprestasi()
    {
        $TingkatPrestasi = TingkatPrestasi::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $TingkatPrestasi,
        ]);
    }

    public function showwilayah()
    {
        $Wilayah = Wilayah::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $Wilayah,
        ]);
    }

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

    public function getagama()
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
                'act' => 'GetAgama',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_agama' => $detai['id_agama']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Agama::updateOrCreate($uniqueKey, $updateData);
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

    public function alattransportasi()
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
                'act' => 'GetAlatTransportasi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_alat_transportasi' => $detai['id_alat_transportasi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        AlatTransportasi::updateOrCreate($uniqueKey, $updateData);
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

    public function allprodi()
    {
        // Tetapkan batas waktu eksekusi agar tidak timeout (jika data sangat besar)
        set_time_limit(-1);

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult; // Mengembalikan error jika token gagal
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token  = $tokenResult['token'];

        try {
            // 1. Ambil data dari API (Timeout ditingkatkan)
            $response = Http::timeout(60)->post($apiUrl, [
                'act'   => 'GetAllProdi',
                'token' => $token
            ]);

            if (!$response->successful()) {
                $statusCode = $response->status();
                // Log error detail API

                return response()->json([
                    'message' => 'API GetAllProdi gagal.',
                    'status'  => $statusCode
                ], $statusCode);
            }

            $apiData = $response->json();

            if (!isset($apiData['data']) || !is_array($apiData['data']) || empty($apiData['data'])) {
                return response()->json(['message' => 'Data prodi kosong atau format tidak sesuai.'], 500);
            }

            $rows = [];
            $timestamp = now();
            $fillableColumns = (new Allprodi())->getFillable();

            // Kolom wajib yang harus ada untuk kunci unik, walaupun tidak di $fillable
            $requiredKeys = ['id_perguruan_tinggi', 'id_jenjang_pendidikan', 'id_prodi'];

            // 2. Persiapan Data (Hanya loop PHP, tanpa kueri DB)
            foreach ($apiData['data'] as $detail) {

                // Gabungkan required keys dengan fillable columns
                $allowedKeys = array_merge($fillableColumns, $requiredKeys);

                // Filter data agar hanya kolom yang diizinkan Model yang dimasukkan
                $filteredData = array_intersect_key($detail, array_flip($allowedKeys));

                // Tambahkan timestamps
                $rows[] = array_merge($filteredData, [
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }

            // Tentukan kolom unik dan update
            $uniqueColumns = ['id_perguruan_tinggi', 'id_jenjang_pendidikan', 'id_prodi'];
            $updateColumns = ['kode_program_studi', 'nama_program_studi', 'status', 'updated_at'];

            // 3. Eksekusi Upsert dengan Chunking dalam Transaksi Database
            DB::beginTransaction(); // Memulai Transaksi

            try {
                // Memecah data menjadi batch (misal 1000 baris per kueri)
                // Ini mengatasi batas prepared statement MySQL.
                $chunks = array_chunk($rows, 1000);


                foreach ($chunks as $chunk) {
                    Allprodi::upsert(
                        $chunk, // Menggunakan chunk data
                        $uniqueColumns,
                        $updateColumns
                    );
                }

                DB::commit(); // Komit transaksi jika semua chunk berhasil

                return response()->json($apiData, 200);
            } catch (\Exception $e) {
                DB::rollBack(); // Rollback jika ada error di tengah proses upsert

                return response()->json([
                    'message' => 'Gagal menyimpan data ke database (Rollback). Silakan periksa log.',
                    'error' => $e->getMessage()
                ], 500);
            }
        } catch (Throwable $e) {
            // Menangkap semua error lain (misalnya koneksi/timeout request)

            return response()->json([
                'message' => 'Error koneksi atau runtime saat sinkronisasi.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    public function allpt()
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
                'act' => 'GetAllPT',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_perguruan_tinggi' => $detai['id_perguruan_tinggi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Allpt::updateOrCreate($uniqueKey, $updateData);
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

    public function bentukpendidikan()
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
                'act' => 'GetBentukPendidikan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_bentuk_pendidikan' => $detai['id_bentuk_pendidikan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        BentukPendidikan::updateOrCreate($uniqueKey, $updateData);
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

    public function ikatankerjasdm()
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
                'act' => 'GetIkatanKerjaSdm',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_ikatan_kerja' => $detai['id_ikatan_kerja']];
                        $updateData = array_merge($uniqueKey, $detai);
                        IkatanKerjaSdm::updateOrCreate($uniqueKey, $updateData);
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

    public function jabfung()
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
                'act' => 'GetJabfung',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jabatan_fungsional' => $detai['id_jabatan_fungsional']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Jabfung::updateOrCreate($uniqueKey, $updateData);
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

    public function jalurmasuk()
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
                'act' => 'GetJalurMasuk',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jalur_masuk' => $detai['id_jalur_masuk']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JalurMasuk::updateOrCreate($uniqueKey, $updateData);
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

    public function jenisevaluasi()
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
                'act' => 'GetJenisEvaluasi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_evaluasi' => $detai['id_jenis_evaluasi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisEvaluasi::updateOrCreate($uniqueKey, $updateData);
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

    public function jeniskeluar()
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
                'act' => 'GetJenisKeluar',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_keluar' => $detai['id_jenis_keluar']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisKeluar::updateOrCreate($uniqueKey, $updateData);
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

    public function jenispendaftaran()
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
                'act' => 'GetJenisPendaftaran',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_daftar' => $detai['id_jenis_daftar']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisPendaftaran::updateOrCreate($uniqueKey, $updateData);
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

    public function jenisprestasi()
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
                'act' => 'GetJenisPrestasi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_prestasi' => $detai['id_jenis_prestasi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisPrestasi::updateOrCreate($uniqueKey, $updateData);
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

    public function jenissertifikasi()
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
                'act' => 'GetJenisSertifikasi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_sertifikasi' => $detai['id_jenis_sertifikasi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisSertifikasi::updateOrCreate($uniqueKey, $updateData);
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

    public function jenissms()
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
                'act' => 'GetJenisSMS',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_sms' => $detai['id_jenis_sms']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisSms::updateOrCreate($uniqueKey, $updateData);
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

    public function jenissubstansi()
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
                'act' => 'GetJenisSubstansi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_substansi' => $detai['id_jenis_substansi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisSubstansi::updateOrCreate($uniqueKey, $updateData);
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

    public function jenistinggal()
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
                'act' => 'GetJenisTinggal',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenis_tinggal' => $detai['id_jenis_tinggal']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenisTinggal::updateOrCreate($uniqueKey, $updateData);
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

    public function jenjangpendidikan()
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
                'act' => 'GetJenjangPendidikan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_jenjang_didik' => $detai['id_jenjang_didik']];
                        $updateData = array_merge($uniqueKey, $detai);
                        JenjangPendidikan::updateOrCreate($uniqueKey, $updateData);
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

    public function kategorikegiatan()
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
                'act' => 'GetKategoriKegiatan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_kategori_kegiatan' => $detai['id_kategori_kegiatan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        KategoriKegiatan::updateOrCreate($uniqueKey, $updateData);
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

    public function kebutuhankhusus()
    {
        set_time_limit(-1);

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token  = $tokenResult['token'];

        try {
            // 1. Ambil data dari API (Timeout ditingkatkan untuk keamanan)
            $response = Http::timeout(60)->post($apiUrl, [
                'act'   => 'GetKebutuhanKhusus',
                'token' => $token
            ]);

            if (!$response->successful()) {
                $statusCode = $response->status();

                return response()->json([
                    'message' => 'API GetKebutuhanKhusus gagal.',
                    'status'  => $statusCode
                ], $statusCode);
            }

            $apiData = $response->json();
            $dataApi = $apiData['data'] ?? [];

            if (empty($dataApi) || !is_array($dataApi)) {
                return response()->json(['message' => 'Data kebutuhan khusus kosong atau format tidak sesuai.'], 200);
            }

            $now    = now();
            $rows   = [];

            // Ambil kolom yang diperbolehkan dari model (untuk filtering data)
            $fillableKeys = array_flip((new KebutuhanKhusus())->getFillable());
            $uniqueKey = 'id_kebutuhan_khusus';

            // 2. Persiapan Data
            foreach ($dataApi as $detail) {

                // Pastikan 'id_kebutuhan_khusus' ada, jika tidak, lewati baris ini
                if (!isset($detail[$uniqueKey])) {
                    continue;
                }

                // Filtering data: hanya ambil kolom yang ada di $fillable atau unique key
                $filteredData = array_intersect_key($detail, $fillableKeys);

                // Masukkan data dengan timestamps
                $rows[] = array_merge($filteredData, [
                    $uniqueKey => $detail[$uniqueKey], // Wajib ada
                    'created_at' => $now, // Wajib diisi jika ini adalah data baru
                    'updated_at' => $now,
                ]);
            }

            $totalData = count($rows);

            // 3. Eksekusi Upsert dengan Chunking dalam Transaksi Database
            DB::beginTransaction(); // <-- INI PENTING UNTUK INTEGRITAS DATA

            try {
                // Gunakan array_chunk native PHP, lebih cepat daripada collect()->chunk()
                $chunks = array_chunk($rows, 1000);

                $uniqueColumns = [$uniqueKey];
                $updateColumns = ['nama_kebutuhan_khusus', 'updated_at'];

                // Tambahkan semua kolom fillable ke updateColumns, kecuali unique key dan created_at
                // Jika Anda ingin semua kolom di-update:
                $allKeys = array_keys(reset($rows));
                $updateColumns = array_diff($allKeys, $uniqueColumns, ['created_at']);

                foreach ($chunks as $chunk) {
                    KebutuhanKhusus::upsert(
                        $chunk,
                        $uniqueColumns,
                        $updateColumns
                    );
                }

                DB::commit();

                return response()->json($apiData, 200);
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json([
                    'message' => 'Gagal menyimpan data ke database (Rollback). Silakan periksa log.',
                    'error' => $e->getMessage()
                ], 500);
            }
        } catch (Throwable $e) {
            // Menangkap semua error koneksi/runtime

            return response()->json([
                'message' => 'Error koneksi atau runtime saat sinkronisasi.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function lembagapangkat()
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
                'act' => 'GetLembagaPengangkat',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_lembaga_angkat' => $detai['id_lembaga_angkat']];
                        $updateData = array_merge($uniqueKey, $detai);
                        LembagaPangkat::updateOrCreate($uniqueKey, $updateData);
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

    public function levelwilayah()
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
                'act' => 'GetLevelWilayah',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_level_wilayah' => $detai['id_level_wilayah']];
                        $updateData = array_merge($uniqueKey, $detai);
                        LevelWilayah::updateOrCreate($uniqueKey, $updateData);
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

    public function negara()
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
                'act' => 'GetNegara',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_negara' => $detai['id_negara']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Negara::updateOrCreate($uniqueKey, $updateData);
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

    public function pangkatgolongan()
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
                'act' => 'GetPangkatGolongan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_pangkat_golongan' => $detai['id_pangkat_golongan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        PangkatGolongan::updateOrCreate($uniqueKey, $updateData);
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

    public function pekerjaan()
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
                'act' => 'GetPekerjaan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_pekerjaan' => $detai['id_pekerjaan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Pekerjaan::updateOrCreate($uniqueKey, $updateData);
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

    public function pembiayaan()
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
                'act' => 'GetPembiayaan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_pembiayaan' => $detai['id_pembiayaan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Pembiayaan::updateOrCreate($uniqueKey, $updateData);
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

    public function penghasilan()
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
                'act' => 'GetPenghasilan',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_penghasilan' => $detai['id_penghasilan']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Penghasilan::updateOrCreate($uniqueKey, $updateData);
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

    public function periode()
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
                'act' => 'GetPeriode',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_prodi' => $detai['id_prodi'],
                            'periode_pelaporan' => $detai['periode_pelaporan']
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        Periode::updateOrCreate($uniqueKey, $updateData);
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

    public function semester()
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
                'act' => 'GetSemester',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_semester' => $detai['id_semester']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Semester::updateOrCreate($uniqueKey, $updateData);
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

    public function statuskeaktifanpegawai()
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
                'act' => 'GetStatusKeaktifanPegawai',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_status_aktif' => $detai['id_status_aktif']];
                        $updateData = array_merge($uniqueKey, $detai);
                        StatusKeaktifanPegawai::updateOrCreate($uniqueKey, $updateData);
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

    public function statuskepegawaian()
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
                'act' => 'GetStatusKepegawaian',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_status_pegawai' => $detai['id_status_pegawai']];
                        $updateData = array_merge($uniqueKey, $detai);
                        StatusKepegawaian::updateOrCreate($uniqueKey, $updateData);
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

    public function statusmahasiswa()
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
                'act' => 'GetStatusMahasiswa',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_status_mahasiswa' => $detai['id_status_mahasiswa']];
                        $updateData = array_merge($uniqueKey, $detai);
                        StatusMahasiswa::updateOrCreate($uniqueKey, $updateData);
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

    public function tahunajar()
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
                'act' => 'GetTahunAjaran',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_tahun_ajaran' => $detai['id_tahun_ajaran']];
                        $updateData = array_merge($uniqueKey, $detai);
                        TahunAjar::updateOrCreate($uniqueKey, $updateData);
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

    public function tingkatprestasi()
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
                'act' => 'GetTingkatPrestasi',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_tingkat_prestasi' => $detai['id_tingkat_prestasi']];
                        $updateData = array_merge($uniqueKey, $detai);
                        TingkatPrestasi::updateOrCreate($uniqueKey, $updateData);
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

    public function wilayah()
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
                'act' => 'GetWilayah',
                'token' => $token
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_level_wilayah' => $detai['id_level_wilayah'],
                            'id_wilayah' => $detai['id_wilayah'],
                            'id_negara' => $detai['id_negara'],
                            'id_induk_wilayah' => $detai['id_induk_wilayah']
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        Wilayah::updateOrCreate($uniqueKey, $updateData);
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
}
