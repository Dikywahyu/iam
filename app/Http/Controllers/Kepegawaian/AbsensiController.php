<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\Absensi;
use App\Models\Kepegawaian\AbsensiSyncState;
use App\Services\Kepegawaian\AbsensiDashboardService;
use Carbon\Carbon;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class AbsensiController extends Controller
{
    private const SYNC_SOURCE_KEY = 'sso_cwcu_absensi';

    /**
     * Menampilkan halaman utama absensi.
     */
    public function index()
    {
        $syncState = Schema::hasTable('absensi_sync_states')
            ? AbsensiSyncState::where('source_key', self::SYNC_SOURCE_KEY)->first()
            : null;

        return view('kepegawaian.absensi.index', compact('syncState'));
    }

    /**
     * Mengambil data absensi untuk keperluan DataTables (AJAX).
     */
    public function getData(Request $request)
    {
        $absensi = Absensi::latest()->limit(500)->get();

        return response()->json([
            'status' => 'success',
            'data' => $absensi,
        ]);
    }

    /**
     * Menarik dan menyinkronkan data absensi secara berkala/batch dari API sistem lama.
     * Pointer `last_api_id` disimpan di tabel `absensi_sync_states` agar selalu memakai ID dari endpoint API,
     * bukan auto-increment `id` pada database IAM.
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

        $syncState = AbsensiSyncState::firstOrCreate(
            ['source_key' => self::SYNC_SOURCE_KEY],
            [
                'endpoint_url' => $apiUrl,
                'last_api_id' => 0,
            ]
        );

        // Gunakan override ?last_id= bila diberikan secara manual, selain itu ambil dari tabel checkpoint API
        $lastApiId = ($request->filled('last_id') && is_numeric($request->input('last_id')))
            ? max(0, (int) $request->input('last_id'))
            : (int) $syncState->last_api_id;

        $response = Http::withHeaders([
            'X-API-KEY' => $apiKey,
        ])->get($apiUrl, [
            'last_id' => $lastApiId,
            'limit' => 1000,
        ]);

        if (!$response->successful()) {
            $syncState->update([
                'endpoint_url' => $apiUrl,
                'last_status' => 'error',
                'last_message' => 'Gagal terhubung ke API sistem lama (HTTP ' . $response->status() . ').',
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung ke API sistem lama.',
                'last_api_id' => $syncState->last_api_id,
            ], 500);
        }

        $result = $response->json();

        if (!isset($result['data']) || empty($result['data'])) {
            $syncState->update([
                'endpoint_url' => $apiUrl,
                'last_batch_count' => 0,
                'last_status' => 'completed',
                'last_message' => 'Sinkronisasi selesai! Semua data sudah terbaru.',
                'last_synced_at' => now(),
            ]);

            return response()->json([
                'status' => 'completed',
                'message' => 'Sinkronisasi selesai! Semua data sudah terbaru.',
                'count' => 0,
                'last_api_id' => $syncState->last_api_id,
                'last_synced_at' => optional($syncState->last_synced_at)->format('d/m/Y H:i:s'),
            ]);
        }

        $rowsToUpsert = [];
        $maxApiId = $lastApiId;
        $lastAbsensisId = $syncState->last_absensis_id;

        foreach ($result['data'] as $item) {
            try {
                if (isset($item['encrypted_data']) && $encrypter) {
                    $decryptedString = $encrypter->decryptString($item['encrypted_data']);
                    $dataAbsen = json_decode($decryptedString, true);
                } else {
                    $dataAbsen = $item;
                }

                if (!is_array($dataAbsen)) {
                    continue;
                }

                $rawApiId = $dataAbsen['id'] ?? ($item['id'] ?? null);
                $absensisId = $dataAbsen['absensis_id'] ?? $rawApiId;

                if ($absensisId !== null) {
                    // Catat ID terbesar yang berasal langsung dari endpoint API
                    $numericApiId = is_numeric($rawApiId)
                        ? (int) $rawApiId
                        : (is_numeric($absensisId) ? (int) $absensisId : null);

                    if ($numericApiId !== null && $numericApiId > $maxApiId) {
                        $maxApiId = $numericApiId;
                        $lastAbsensisId = (string) $absensisId;
                    }

                    // --- PEMBERSIH FORMAT WAKTU_TAP ---
                    $waktuTap = $dataAbsen['waktu_tap'] ?? null;
                    if ($waktuTap) {
                        if (strlen($waktuTap) >= 8 && str_contains($waktuTap, ':')) {
                            $waktuTap = substr(trim($waktuTap), -8);
                        }

                        $waktuTap = preg_replace('/[^0-9:]/', '', $waktuTap);

                        if (strlen($waktuTap) === 5) {
                            $waktuTap .= ':00';
                        }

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
        $hasMore = count($result['data']) >= 1000 && $maxApiId > $lastApiId;

        DB::transaction(function () use ($rowsToUpsert, $batchCount, $syncState, $apiUrl, $maxApiId, $lastAbsensisId, $hasMore) {
            if ($batchCount > 0) {
                Absensi::upsert(
                    $rowsToUpsert,
                    ['absensis_id'],
                    ['datauser_id', 'koordinat_latitude', 'koordinat_longitude', 'koordinat_wilayah', 'type_absen', 'waktu_tap', 'status_tab', 'time_line', 'updated_at']
                );
            }

            $syncState->update([
                'endpoint_url' => $apiUrl,
                'last_api_id' => $maxApiId,
                'last_absensis_id' => $lastAbsensisId,
                'last_batch_count' => $batchCount,
                'last_status' => $hasMore ? 'ongoing' : 'completed',
                'last_message' => "Berhasil menyinkronkan {$batchCount} data (API ID terakhir: {$maxApiId}).",
                'last_synced_at' => now(),
            ]);
        });

        usleep(500000);

        return response()->json([
            'status' => 'ongoing',
            'message' => "Berhasil menyinkronkan {$batchCount} data (Last API ID: {$maxApiId})...",
            'has_more' => $hasMore,
            'count' => $batchCount,
            'previous_api_id' => $lastApiId,
            'last_api_id' => $maxApiId,
            'last_synced_at' => optional($syncState->fresh()->last_synced_at)->format('d/m/Y H:i:s'),
        ]);
    }

    /**
     * Rekam absensi Masuk / Keluar langsung dari Dashboard untuk role Tendik & Dosen
     * dengan validasi jarak geofence maksimal 150 meter dari titik kampus.
     */
    public function tapDashboard(Request $request)
    {
        $user = Auth::user();

        if (!AbsensiDashboardService::canUseDashboardAbsensi($user)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Fitur absensi dashboard hanya tersedia untuk pengguna dengan role Tendik atau Dosen.',
            ], 403);
        }

        $karyawan = AbsensiDashboardService::resolveKaryawan($user);
        if (!$karyawan || empty($karyawan->user_id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun Anda belum terhubung dengan data Karyawan. Silakan klaim profil di Portal Gaji terlebih dahulu.',
            ], 422);
        }

        $validated = $request->validate([
            'type_absen' => 'required|in:Masuk,Keluar',
            'latitude'   => 'required|numeric|between:-90,90',
            'longitude'  => 'required|numeric|between:-180,180',
            'accuracy'   => 'nullable|numeric|min:0',
        ], [
            'type_absen.required' => 'Jenis absensi wajib dipilih.',
            'type_absen.in'       => 'Jenis absensi harus Masuk atau Keluar.',
            'latitude.required'   => 'Koordinat lokasi GPS (latitude) tidak terdeteksi.',
            'longitude.required'  => 'Koordinat lokasi GPS (longitude) tidak terdeteksi.',
        ]);

        $campusLat = (float) config('kepegawaian.absensi.campus_latitude', -8.0228469);
        $campusLon = (float) config('kepegawaian.absensi.campus_longitude', 112.6244538);
        $maxRadius = (int) config('kepegawaian.absensi.max_radius_meters', 150);
        $campusName = (string) config('kepegawaian.absensi.campus_name', 'Universitas Cipta Wacana (CWCU)');

        $userLat = (float) $validated['latitude'];
        $userLon = (float) $validated['longitude'];
        $distanceMeters = AbsensiDashboardService::calculateDistanceMeters($campusLat, $campusLon, $userLat, $userLon);
        $roundedDistance = (int) round($distanceMeters);

        if ($distanceMeters > $maxRadius) {
            return response()->json([
                'status' => 'error',
                'message' => "Lokasi Anda berjarak sekitar {$roundedDistance} meter dari {$campusName}. Absensi hanya diperbolehkan dalam radius maksimal {$maxRadius} meter.",
                'distance_meters' => $roundedDistance,
                'max_radius_meters' => $maxRadius,
            ], 422);
        }

        $currentSummary = AbsensiDashboardService::getWeeklyAndTodaySummary($user, $karyawan);
        $today = $currentSummary['today'];
        $type = $validated['type_absen'];

        if ($type === 'Masuk' && $today['has_masuk']) {
            return response()->json([
                'status' => 'error',
                'message' => "Anda sudah melakukan Absen Masuk hari ini pada pukul {$today['jam_masuk']}.",
            ], 422);
        }

        if ($type === 'Keluar' && !$today['has_masuk']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda belum melakukan Absen Masuk hari ini.',
            ], 422);
        }

        if ($type === 'Keluar' && $today['has_keluar']) {
            return response()->json([
                'status' => 'error',
                'message' => "Anda sudah melakukan Absen Keluar hari ini pada pukul {$today['jam_keluar']}.",
            ], 422);
        }

        $now = Carbon::now();
        $accuracyNote = isset($validated['accuracy'])
            ? ', Akurasi GPS: ±' . (int) round((float) $validated['accuracy']) . ' m'
            : '';

        Absensi::create([
            'absensis_id'         => 'DASH-' . $now->format('YmdHis') . '-' . $karyawan->id,
            'datauser_id'         => (string) $karyawan->user_id,
            'koordinat_latitude'  => (string) $userLat,
            'koordinat_longitude' => (string) $userLon,
            'koordinat_wilayah'   => "{$campusName} ({$roundedDistance} m)",
            'type_absen'          => $type,
            'waktu_tap'           => AbsensiDashboardService::formatWaktuTapForColumn($now),
            'status_tab'          => 'Dashboard GPS',
            'time_line'           => "Absen {$type} via Dashboard (Jarak: {$roundedDistance} m{$accuracyNote})",
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);

        $updatedSummary = AbsensiDashboardService::getWeeklyAndTodaySummary($user, $karyawan);

        return response()->json([
            'status' => 'success',
            'message' => "Absen {$type} berhasil dicatat pada pukul " . $now->format('H:i:s') . " (jarak {$roundedDistance} meter dari kampus).",
            'distance_meters' => $roundedDistance,
            'weekly' => $updatedSummary['weekly'],
            'today' => $updatedSummary['today'],
        ]);
    }
}
