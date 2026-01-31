<?php

namespace App\Http\Controllers\Feeder;

use App\Models\Feeder;
use App\Models\Feeder\Dosen;
use App\Models\Feeder\Dosen\{
    AktivitasMengajarDosen,
    BimbinganDosen,
    DosenPengajarKelas,
    MahasiswaBimbingDosen,
    PenugasanDosen,
    RiwayatFungsionalDosen,
    RiwayatPangkatDosen,
    RiwayatPendidikanDosen,
    RiwayatPenelitianDosen,
    RiwayatSertifikasiDosen,
};
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class DosenController extends Controller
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

    public function getdosen()
    {
        set_time_limit(-1);

        // 1. Panggil gettoken() dan tangani jika hasilnya adalah response (error)
        $tokenResult = $this->gettoken();
        $getaktivitasmengajardosen = $this->getaktivitasmengajardosen();
        $getdosenpembimbing = $this->getdosenpembimbing();
        $getdosenpengajarkelaskuliah = $this->getdosenpengajarkelaskuliah();
        $getmahasiswabimbingandosen = $this->getmahasiswabimbingandosen();
        $detailpenugasandosen = $this->detailpenugasandosen();
        $getriwayatfungsionaldosen = $this->getriwayatfungsionaldosen();
        $getriwayatpangkatdosen = $this->getriwayatpangkatdosen();
        $getriwayatpendidikandosen = $this->getriwayatpendidikandosen();
        $getriwayatsertifikasidosen = $this->getriwayatsertifikasidosen();
        $getriwayatpenelitiandosen = $this->getriwayatpenelitiandosen();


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
                'act' => 'DetailBiodataDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = ['id_dosen' => $detai['id_dosen']];
                        $updateData = array_merge($uniqueKey, $detai);
                        Dosen::updateOrCreate($uniqueKey, $updateData);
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
        $query = Dosen::orderBy('nama_dosen', 'asc');
        // Tambahkan pencarian keyword untuk Select2
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_dosen', 'LIKE', "%$keyword%")
                    ->orWhere('nidn', 'LIKE', "%$keyword%")
                    ->orWhere('nip', 'LIKE', "%$keyword%");
            });
        }

        if ($request->filled('id_status_aktif') && $request->id_status_aktif != '') {
            $query->where('id_status_aktif', $request->id_status_aktif);
        }

        if ($request->filled('id_prodi') && $request->id_prodi != '') {
            $query->where('id_prodi', $request->id_prodi);
        }


        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function updateProdi(Request $request)
    {
        // Validasi
        $request->validate([
            'id_prodi' => 'required',
            'id_dosens' => 'required|array', // Menerima array dari Select2 Multiple
        ]);

        try {
            $id_prodi = $request->id_prodi;

            // Decode hashid jika yang dikirim adalah hashid
            // Namun jika yang dikirim adalah UUID 'id_dosen' dari Feeder, lewati tahap ini.
            $ids = collect($request->id_dosens)->map(function ($hashid) {
                return Dosen::decodeHashid($hashid); // Sesuaikan dengan nama method di trait HasHashid Anda
            })->toArray();

            $affected = Dosen::whereIn('id', $ids)->update(['id_prodi' => $id_prodi]);

            return response()->json([
                'status' => 'success',
                'message' => $affected . ' dosen berhasil diupdate.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function idataaktivitasmengajardosen(Request $request)
    {
        $query = AktivitasMengajarDosen::orderBy('nama_periode', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_periode') && $request->id_periode != '') {
            $query->where('id_periode', $request->id_periode);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatadosenpembimbing(Request $request)
    {
        $query = BimbinganDosen::orderBy('nim', 'desc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_kategori_kegiatan') && $request->id_kategori_kegiatan != '') {
            $query->where('id_kategori_kegiatan', $request->id_kategori_kegiatan);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatadosenpengajarkelaskuliah(Request $request)
    {
        $query = DosenPengajarKelas::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }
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
        ]);
    }

    public function idatamahasiswabimbingandosen(Request $request)
    {
        $query = MahasiswaBimbingDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_kategori_kegiatan') && $request->id_kategori_kegiatan != '') {
            $query->where('id_kategori_kegiatan', $request->id_kategori_kegiatan);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatadetailpenugasandosen(Request $request)
    {
        $query = PenugasanDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_tahun_ajaran') && $request->id_tahun_ajaran != '') {
            $query->where('id_tahun_ajaran', $request->id_tahun_ajaran);
        }


        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatariwayatfungsionaldosen(Request $request)
    {
        $query = RiwayatFungsionalDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatariwayatpangkatdosen(Request $request)
    {
        $query = RiwayatPangkatDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_pangkat_golongan') && $request->id_pangkat_golongan != '') {
            $query->where('id_pangkat_golongan', $request->id_pangkat_golongan);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatariwayatpendidikandosen(Request $request)
    {
        $query = RiwayatPendidikanDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        if ($request->filled('id_jenjang_pendidikan') && $request->id_jenjang_pendidikan != '') {
            $query->where('id_jenjang_pendidikan', $request->id_jenjang_pendidikan);
        }


        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatariwayatsertifikasidosen(Request $request)
    {
        $query = RiwayatSertifikasiDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }

    public function idatariwayatpenelitiandosen(Request $request)
    {
        $query = RiwayatPenelitianDosen::orderBy('nama_dosen', 'asc');

        if ($request->filled('id_dosen') && $request->id_dosen != '') {
            $query->where('id_dosen', $request->id_dosen);
        }

        $feeders = $query->get();

        return response()->json([
            'success' => true,
            'data' => $feeders,
        ]);
    }


    public function getaktivitasmengajardosen()
    {
        set_time_limit(-1);

        $tokenResult = $this->gettoken();
        if ($tokenResult instanceof \Illuminate\Http\JsonResponse) {
            return $tokenResult;
        }

        $apiUrl = $tokenResult['apiUrl'];
        $token = $tokenResult['token'];

        // --- Pengaturan Pagination ---
        $pageSize = 300; // Jumlah data per permintaan (sesuaikan)
        $offset = 0;
        $totalRecordsProcessed = 0;

        while (true) {
            try {
                // Lakukan permintaan dengan LIMIT dan OFFSET
                $response = \Illuminate\Support\Facades\Http::timeout(60)->post($apiUrl, [
                    'act' => 'GetAktivitasMengajarDosen',
                    'token' => $token,
                    'limit' => $pageSize, // Parameter Pagination
                    'offset' => $offset   // Parameter Pagination
                ]);

                if ($response->successful()) {
                    $apiData = $response->json();

                    if (!isset($apiData['data']) || !is_array($apiData['data'])) {
                        break; // Berhenti jika tidak ada data pada halaman ini
                    }

                    $chunkData = $apiData['data'];
                    $count = count($chunkData);

                    // Proses Penyimpanan/Update Data dalam Batch
                    foreach ($chunkData as $detail) {
                        $uniqueKey = [
                            'id_registrasi_dosen' => $detail['id_registrasi_dosen'],
                            'id_dosen' => $detail['id_dosen'],
                            'id_periode' => $detail['id_periode'],
                            'id_prodi' => $detail['id_prodi'],
                            'id_matkul' => $detail['id_matkul'],
                            'id_kelas' => $detail['id_kelas'],
                        ];
                        $updateData = array_merge($uniqueKey, $detail);
                        AktivitasMengajarDosen::updateOrCreate($uniqueKey, $updateData);
                    }

                    $totalRecordsProcessed += $count;

                    if ($count < $pageSize) {
                        break; // Selesai
                    }
                    return response()->json($apiData, 200);
                    // $offset += $pageSize; // Lanjut ke offset berikutnya

                } else {
                    $statusCode = $response->status();
                    return response()->json(['message' => 'API GetAktivitasMengajarDosen gagal pada offset ' . $offset . '. Status: ' . $statusCode], $statusCode);
                }
            } catch (\Illuminate\Http\Client\RequestException $e) {
                $timeoutMessage = 'Gagal koneksi atau timeout saat meminta data pada offset ' . $offset . ': ' . $e->getMessage();
                return response()->json(['message' => $timeoutMessage], 504);
            }
        }

        // return response()->json([
        //     'message' => 'Sinkronisasi aktivitas mengajar dosen berhasil diselesaikan.',
        //     'total_data_diproses' => $totalRecordsProcessed
        // ], 200);
    }

    public function getdosenpembimbing()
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
                'act' => 'GetDosenPembimbing',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_kategori_kegiatan' => $detai['id_kategori_kegiatan'],
                            'id_bimbing_mahasiswa' => $detai['id_bimbing_mahasiswa'],
                            'id_aktivitas' => $detai['id_aktivitas'],
                            'id_registrasi_mahasiswa' => $detai['id_registrasi_mahasiswa'],
                            'id_dosen' => $detai['id_dosen'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        BimbinganDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getdosenpengajarkelaskuliah()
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
                'act' => 'GetDosenPengajarKelasKuliah',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_aktivitas_mengajar' => $detai['id_aktivitas_mengajar'],
                            'id_registrasi_dosen' => $detai['id_registrasi_dosen'],
                            'id_dosen' => $detai['id_dosen'],
                            'id_kelas_kuliah' => $detai['id_kelas_kuliah'],
                            'id_substansi' => $detai['id_substansi'],
                            'id_jenis_evaluasi' => $detai['id_jenis_evaluasi'],
                            'id_prodi' => $detai['id_prodi'],
                            'id_semester' => $detai['id_semester'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        DosenPengajarKelas::updateOrCreate($uniqueKey, $updateData);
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

    public function getmahasiswabimbingandosen()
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
                'act' => 'GetMahasiswaBimbinganDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_aktivitas' => $detai['id_aktivitas'],
                            'id_bimbing_mahasiswa' => $detai['id_bimbing_mahasiswa'],
                            'id_kategori_kegiatan' => $detai['id_kategori_kegiatan'],
                            'id_dosen' => $detai['id_dosen'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        MahasiswaBimbingDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function detailpenugasandosen()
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
                'act' => 'GetListPenugasanDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_registrasi_dosen' => $detai['id_registrasi_dosen'],
                            'id_dosen' => $detai['id_dosen'],
                            'id_tahun_ajaran' => $detai['id_tahun_ajaran'],
                            'id_perguruan_tinggi' => $detai['id_perguruan_tinggi'],
                            'id_prodi' => $detai['id_prodi'],
                            'id_stat_pegawai' => $detai['id_stat_pegawai'],
                            'id_jns_keluar' => $detai['id_jns_keluar'],
                            'id_ikatan_kerja' => $detai['id_ikatan_kerja'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        PenugasanDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getriwayatfungsionaldosen()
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
                'act' => 'GetRiwayatFungsionalDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_dosen' => $detai['id_dosen'],
                            'id_jabatan_fungsional' => $detai['id_jabatan_fungsional'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatFungsionalDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getriwayatpangkatdosen()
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
                'act' => 'GetRiwayatPangkatDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_dosen' => $detai['id_dosen'],
                            'id_pangkat_golongan' => $detai['id_pangkat_golongan'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatPangkatDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getriwayatpendidikandosen()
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
                'act' => 'GetRiwayatPendidikanDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_dosen' => $detai['id_dosen'],
                            'id_bidang_studi' => $detai['id_bidang_studi'],
                            'id_jenjang_pendidikan' => $detai['id_jenjang_pendidikan'],
                            'id_gelar_akademik' => $detai['id_gelar_akademik'],
                            'id_perguruan_tinggi' => $detai['id_perguruan_tinggi'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatPendidikanDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getriwayatsertifikasidosen()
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
                'act' => 'GetRiwayatSertifikasiDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_dosen' => $detai['id_dosen'],
                            'nidn' => $detai['nidn'],
                            'nuptk' => $detai['nuptk'],
                            'nama_dosen' => $detai['nama_dosen'],
                            'nomor_peserta' => $detai['nomor_peserta'],
                            'id_bidang_studi' => $detai['id_bidang_studi'],
                            'nama_bidang_studi' => $detai['nama_bidang_studi'],
                            'id_jenis_sertifikasi' => $detai['id_jenis_sertifikasi'],
                            'nama_jenis_sertifikasi' => $detai['nama_jenis_sertifikasi'],
                            'tahun_sertifikasi' => $detai['tahun_sertifikasi'],
                            'sk_sertifikasi' => $detai['sk_sertifikasi'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatSertifikasiDosen::updateOrCreate($uniqueKey, $updateData);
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

    public function getriwayatpenelitiandosen()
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
                'act' => 'GetRiwayatPenelitianDosen',
                'token' => $token // KOREKSI: Gunakan variabel $token yang diekstrak
            ]);

            if ($response->successful()) {
                $apiData = $response->json();

                // Jika Anda ingin langsung menyimpan data ke database (updateOrCreate)
                if (isset($apiData['data']) && is_array($apiData['data'])) {
                    foreach ($apiData['data'] as $detai) {
                        $uniqueKey = [
                            'id_dosen' => $detai['id_dosen'],
                            'id_penelitian' => $detai['id_penelitian'],
                            'id_kelompok_bidang' => $detai['id_kelompok_bidang'],
                            'id_lembaga_iptek' => $detai['id_lembaga_iptek'],
                        ];
                        $updateData = array_merge($uniqueKey, $detai);
                        RiwayatPenelitianDosen::updateOrCreate($uniqueKey, $updateData);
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
