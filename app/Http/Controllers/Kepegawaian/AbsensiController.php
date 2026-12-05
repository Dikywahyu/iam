<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Encryption\Encrypter;
use App\Models\Kepegawaian\Absensi; // Sesuaikan dengan nama model absensi Anda jika ada
use Illuminate\Support\Facades\Validator;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman utama absensi.
     */
    public function index()
    {
        return view('kepegawaian.absensi.index');
    }

    /**
     * Mengambil data absensi untuk keperluan DataTables (AJAX).
     */
    public function getData(Request $request)
    {
        // Contoh mengambil data lokal yang sudah disinkronkan
        $absensi = Absensi::latest()->limit(500)->get();

        return response()->json([
            'status' => 'success',
            'data' => $absensi
        ]);
    }

    /**
     * Menarik dan menyinkronkan data absensi secara berkala/batch dari API sistem lama.
     */
    public function syncAbsensi(Request $request)
    {
        $apiUrl = 'https://sso.cwcu.ac.id/api/v1/absensi';
        $apiKey = 'KUNCI_RAHASIA_ANDA_DISINI'; 

        $rawKey = env('CUSTOM_API_KEY');
        if ($rawKey && str_starts_with($rawKey, 'base64:')) {
            $rawKey = base64_decode(substr($rawKey, 7));
        }
        $encrypter = $rawKey ? new Encrypter($rawKey, 'AES-256-CBC') : null;

        // PERBAIKAN: Gunakan max(id) dari data lokal (atau simpan id asli server) 
        // Asumsikan kolom 'id' di lokal merekam id integer asli dari sistem lama.
        // Jika id lokal auto-increment sendiri, kita butuh kolom tambahan misal 'server_id'.
        // Atau cara cepat: simpan 'id' asli server ke kolom 'absensis_id' jika bentuknya angka, 
        // atau lacak menggunakan max(id) lokal:
        $lastServerId = Absensi::max('id') ?? 0; 
        // *Catatan: Jika kolom 'id' lokal Anda adalah auto-increment baru yang dimulai dari 1, 
        // maka gunakan max('id') lokal ini sebagai 'last_id' karena nilainya akan terus bertambah 1, 2, 3... 
        // seiring masuknya data.*

        $response = Http::withHeaders([
            'X-API-KEY' => $apiKey
        ])->get($apiUrl, [
            'last_id' => $lastServerId,
            'limit' => 1000 
        ]);

        if (!$response->successful()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung ke API sistem lama.'
            ], 500);
        }

        $result = $response->json();
        
        if (!isset($result['data']) || empty($result['data'])) {
            return response()->json([
                'status' => 'completed',
                'message' => 'Sinkronisasi selesai! Semua data sudah terbaru.',
                'count' => 0
            ]);
        }

        $rowsToUpsert = [];
        foreach ($result['data'] as $item) {
            try {
                if (isset($item['encrypted_data']) && $encrypter) {
                    $decryptedString = $encrypter->decryptString($item['encrypted_data']);
                    $dataAbsen = json_decode($decryptedString, true);
                } else {
                    $dataAbsen = $item;
                }

                if (isset($dataAbsen['id']) || isset($dataAbsen['absensis_id'])) {
                    $absensisId = $dataAbsen['absensis_id'] ?? $dataAbsen['id'];
                    
                    // --- PEMBERSIH FORMAT WAKTU_TAP ---
                    $waktuTap = $dataAbsen['waktu_tap'] ?? null;
                    if ($waktuTap) {
                        // Jika formatnya mengandung gabungan tanggal (misal: "2025092514:16:57" atau "2025-09-25 14:16:57")
                        // Ambil 8 karakter terakhir yang merepresentasikan format HH:MM:SS
                        if (strlen($waktuTap) >= 8 && str_contains($waktuTap, ':')) {
                            $waktuTap = substr(trim($waktuTap), -8);
                        }
                    
                        // Bersihkan karakter non-angka dan non-titik dua selain itu
                        $waktuTap = preg_replace('/[^0-9:]/', '', $waktuTap);
                        
                        // Jika format hanya HH:MM, tambahkan detik
                        if (strlen($waktuTap) === 5) {
                            $waktuTap .= ':00';
                        }
                        
                        // Validasi akhir harus berformat HH:MM:SS (panjang tepat 8 karakter)
                        if (strlen($waktuTap) !== 8) {
                            $waktuTap = null;
                        }
                    }
                    // ----------------------------------

                    $rowsToUpsert[] = [
                        'absensis_id'         => $absensisId,
                        'datauser_id'         => $dataAbsen['datauser_id'] ?? null,
                        'koordinat_latitude'  => $dataAbsen['koordinat_latitude'] ?? null,
                        'koordinat_longitude' => $dataAbsen['koordinat_longitude'] ?? null,
                        'koordinat_wilayah'   => $dataAbsen['koordinat_wilayah'] ?? null,
                        'type_absen'          => $dataAbsen['type_absen'] ?? null,
                        'waktu_tap'           => $waktuTap,
                        'status_tab'          => $dataAbsen['status_tab'] ?? null,
                        'time_line'           => $dataAbsen['time_line'] ?? null,
                        'created_at'          => $dataAbsen['created_at'] ?? now(),
                        'updated_at'          => $dataAbsen['updated_at'] ?? now(),
                    ];
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        $batchCount = count($rowsToUpsert);

        if ($batchCount > 0) {
            // Simpan secara aman menggunakan Transaction & Bulk Upsert
            \DB::transaction(function () use ($rowsToUpsert) {
                Absensi::upsert(
                    $rowsToUpsert,
                    ['absensis_id'], // Kunci unik untuk mendeteksi duplikat
                    ['datauser_id', 'koordinat_latitude', 'koordinat_longitude', 'koordinat_wilayah', 'type_absen', 'waktu_tap', 'status_tab', 'time_line', 'updated_at']
                );
            });
        }
        
        usleep(500000);

        // Jika data yang ditarik pas 1000, asumsikan masih ada data berikutnya
        $hasMore = $batchCount >= 1000;

        return response()->json([
            'status' => 'ongoing',
            'message' => "Berhasil menyinkronkan {$batchCount} data...",
            'has_more' => $hasMore,
            'count' => $batchCount
        ]);
    }
}