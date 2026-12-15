<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use App\Models\Kepegawaian\Absensi;
use App\Models\Kepegawaian\AbsensiSyncState;
use App\Services\Kepegawaian\AbsensiDashboardService;
use Carbon\Carbon;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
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

        $type = $validated['type_absen'];
        $now = Carbon::now();
        $accuracyNote = isset($validated['accuracy'])
            ? ', Akurasi GPS: ±' . (int) round((float) $validated['accuracy']) . ' m'
            : '';

        Absensi::create([
            'absensis_id'         => 'DASH-' . $now->format('YmdHis') . '-' . $karyawan->id . '-' . random_int(100, 999),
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

    /**
     * Upload & import data absensi dari file CSV atau Excel mesin absensi.
     */
    public function importMesin(Request $request)
    {
        $file = $request->file('file');
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx|max:10240',
        ], [
            'file.required' => 'Pilih file CSV atau Excel dari mesin absensi terlebih dahulu.',
            'file.mimes'    => 'Format file harus berupa CSV (.csv / .txt) atau Excel (.xlsx).',
        ]);

        $isXlsx = strtolower($file->getClientOriginalExtension()) === 'xlsx';

        // Cache karyawan berdasarkan nip_mesin
        $karyawanByNip = \App\Models\Kepegawaian\Karyawan::query()
            ->whereNotNull('nip_mesin')
            ->where('nip_mesin', '!=', '')
            ->get()
            ->keyBy(fn ($k) => trim((string) $k->nip_mesin));
        $karyawanByNormalizedNip = $karyawanByNip->keyBy(
            fn ($k) => ltrim(trim((string) $k->nip_mesin), '0') ?: '0'
        );

        $rowsToUpsert = [];
        $unmatchedNips = [];
        $matchedKaryawan = [];
        $colMap = null;

        foreach ($this->readImportRows($file) as $row) {
            if ($colMap === null) {
                $normalized = array_map(
                    fn ($value) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', $value))),
                    $row
                );
                if (in_array('tanggal', $normalized, true) && in_array('nip', $normalized, true)) {
                    $colMap = array_flip($normalized);
                }
                continue;
            }

            $tanggalRaw = trim((string) ($row[$colMap['tanggal']] ?? ''));
            $nipRaw = trim((string) ($row[$colMap['nip']] ?? ''));
            if ($tanggalRaw === '' || $nipRaw === '') {
                continue;
            }

            if ($isXlsx && is_numeric($tanggalRaw) && (float) $tanggalRaw >= 1) {
                $tanggalRaw = Carbon::create(1899, 12, 30)
                    ->addDays((int) $tanggalRaw)
                    ->format('d-m-Y');
            }

            $normalizedNip = ltrim($nipRaw, '0') ?: '0';
            $karyawan = $karyawanByNip->get($nipRaw) ?? $karyawanByNormalizedNip->get($normalizedNip);
            if (!$karyawan) {
                $namaCsv = trim((string) ($row[$colMap['nama'] ?? -1] ?? ''));
                $unmatchedNips[$nipRaw] = $namaCsv ? "{$nipRaw} ({$namaCsv})" : $nipRaw;
                continue;
            }

            try {
                $dateYmd = Carbon::createFromFormat('d-m-Y', $tanggalRaw)->format('Y-m-d');
            } catch (\Throwable $e) {
                try {
                    $dateYmd = Carbon::parse($tanggalRaw)->format('Y-m-d');
                } catch (\Throwable $e2) {
                    continue;
                }
            }

            $datauserId = (string) ($karyawan->user_id ?: ($karyawan->id_user ?: $karyawan->id));
            $matchedKaryawan[$karyawan->id] = true;
            $databaseNip = trim((string) $karyawan->nip_mesin);

            $jamKerja = trim((string) ($row[$colMap['jam kerja'] ?? -1] ?? ''));
            $scanMasuk = trim((string) ($row[$colMap['scan masuk'] ?? -1] ?? ''));
            $snMasuk = trim((string) ($row[$colMap['sn scan masuk'] ?? -1] ?? ''));
            $scanPulang = trim((string) ($row[$colMap['scan pulang'] ?? -1] ?? ''));
            $snPulang = trim((string) ($row[$colMap['sn scan pulang'] ?? -1] ?? ''));

            if ($isXlsx) {
                $scanMasuk = $this->normalizeExcelTime($scanMasuk);
                $scanPulang = $this->normalizeExcelTime($scanPulang);
            }

            if ($scanMasuk !== '' && preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $scanMasuk)) {
                $dtMasuk = Carbon::parse("{$dateYmd} {$scanMasuk}");
                $rowsToUpsert[] = [
                    'absensis_id'         => "MESIN-{$databaseNip}-{$dateYmd}-IN",
                    'datauser_id'         => $datauserId,
                    'koordinat_latitude'  => null,
                    'koordinat_longitude' => null,
                    'koordinat_wilayah'   => $jamKerja ?: 'Mesin Absensi',
                    'type_absen'          => 'Masuk',
                    'waktu_tap'           => AbsensiDashboardService::formatWaktuTapForColumn($dtMasuk),
                    'status_tab'          => 'Mesin Absensi',
                    'time_line'           => 'Scan Masuk Mesin' . ($snMasuk ? " ({$snMasuk})" : ''),
                    'created_at'          => $dtMasuk,
                    'updated_at'          => now(),
                ];
            }

            if ($scanPulang !== '' && preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $scanPulang)) {
                $dtPulang = Carbon::parse("{$dateYmd} {$scanPulang}");
                $rowsToUpsert[] = [
                    'absensis_id'         => "MESIN-{$databaseNip}-{$dateYmd}-OUT",
                    'datauser_id'         => $datauserId,
                    'koordinat_latitude'  => null,
                    'koordinat_longitude' => null,
                    'koordinat_wilayah'   => $jamKerja ?: 'Mesin Absensi',
                    'type_absen'          => 'Keluar',
                    'waktu_tap'           => AbsensiDashboardService::formatWaktuTapForColumn($dtPulang),
                    'status_tab'          => 'Mesin Absensi',
                    'time_line'           => 'Scan Pulang Mesin' . ($snPulang ? " ({$snPulang})" : ''),
                    'created_at'          => $dtPulang,
                    'updated_at'          => now(),
                ];
            }
        }

        if ($colMap === null) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Header file tidak dikenali. Pastikan terdapat kolom "Tanggal" dan "NIP".',
            ], 422);
        }

        $savedCount = count($rowsToUpsert);
        if ($savedCount > 0) {
            DB::transaction(function () use ($rowsToUpsert) {
                foreach (array_chunk($rowsToUpsert, 500) as $chunk) {
                    Absensi::upsert(
                        $chunk,
                        ['absensis_id'],
                        ['datauser_id', 'koordinat_wilayah', 'type_absen', 'waktu_tap', 'status_tab', 'time_line', 'created_at', 'updated_at']
                    );
                }
            });
        }

        return response()->json([
            'status'          => 'success',
            'message'         => "Berhasil mengimpor {$savedCount} data tap absensi dari " . count($matchedKaryawan) . " karyawan.",
            'imported_count'  => $savedCount,
            'matched_users'   => count($matchedKaryawan),
            'unmatched_nips'  => array_values($unmatchedNips),
        ]);
    }

    private function readImportRows(UploadedFile $file): \Generator
    {
        if (strtolower($file->getClientOriginalExtension()) !== 'xlsx') {
            $handle = fopen($file->getRealPath(), 'r');
            if (!$handle) {
                throw new \RuntimeException('Gagal membaca file CSV.');
            }

            try {
                while (($row = fgetcsv($handle, 0, ',')) !== false) {
                    yield $row;
                }
            } finally {
                fclose($handle);
            }

            return;
        }

        if (!class_exists(\ZipArchive::class)) {
            throw new \RuntimeException('Ekstensi PHP zip diperlukan untuk membaca file Excel.');
        }

        $zip = new \ZipArchive();
        if ($zip->open($file->getRealPath()) !== true) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'file' => 'File Excel tidak dapat dibuka. Pastikan file .xlsx valid.',
            ]);
        }

        try {
            $namespace = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
            $relationshipNamespace = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
            $workbookXml = $zip->getFromName('xl/workbook.xml');
            $relationshipsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

            if ($workbookXml === false || $relationshipsXml === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'Struktur file Excel tidak dikenali.',
                ]);
            }

            $workbook = simplexml_load_string($workbookXml, \SimpleXMLElement::class, LIBXML_NONET);
            $relationships = simplexml_load_string($relationshipsXml, \SimpleXMLElement::class, LIBXML_NONET);
            if ($workbook === false || $relationships === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'Struktur file Excel tidak valid.',
                ]);
            }

            $workbook->registerXPathNamespace('x', $namespace);
            $sheets = $workbook->xpath('/x:workbook/x:sheets/x:sheet') ?: [];
            $firstSheet = $sheets[0] ?? null;
            if (!$firstSheet) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'File Excel tidak memiliki worksheet.',
                ]);
            }

            $sheetAttributes = $firstSheet->attributes($relationshipNamespace);
            $relationshipId = (string) ($sheetAttributes['id'] ?? '');
            $sheetTarget = null;
            $relationships->registerXPathNamespace('p', 'http://schemas.openxmlformats.org/package/2006/relationships');
            foreach ($relationships->xpath('/p:Relationships/p:Relationship') ?: [] as $relationship) {
                $attributes = $relationship->attributes();
                if ((string) ($attributes['Id'] ?? '') === $relationshipId) {
                    $sheetTarget = (string) ($attributes['Target'] ?? '');
                    break;
                }
            }

            if (!$sheetTarget) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'Worksheet pertama pada file Excel tidak ditemukan.',
                ]);
            }

            $sheetPath = str_starts_with($sheetTarget, '/')
                ? ltrim($sheetTarget, '/')
                : 'xl/' . $sheetTarget;
            $sheetXml = $zip->getFromName($sheetPath);
            if ($sheetXml === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'Data worksheet pada file Excel tidak dapat dibaca.',
                ]);
            }

            $worksheet = simplexml_load_string($sheetXml, \SimpleXMLElement::class, LIBXML_NONET);
            if ($worksheet === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'file' => 'Data worksheet pada file Excel tidak valid.',
                ]);
            }

            $sharedStrings = [];
            $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedStringsXml !== false) {
                $sharedStringTable = simplexml_load_string($sharedStringsXml, \SimpleXMLElement::class, LIBXML_NONET);
                if ($sharedStringTable === false) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'file' => 'Daftar teks pada file Excel tidak valid.',
                    ]);
                }

                $sharedStringTable->registerXPathNamespace('x', $namespace);
                foreach ($sharedStringTable->xpath('/x:sst/x:si') ?: [] as $sharedString) {
                    $sharedString->registerXPathNamespace('x', $namespace);
                    $parts = $sharedString->xpath('.//x:t') ?: [];
                    $sharedStrings[] = implode('', array_map('strval', $parts));
                }
            }

            $worksheet->registerXPathNamespace('x', $namespace);
            foreach ($worksheet->xpath('/x:worksheet/x:sheetData/x:row') ?: [] as $worksheetRow) {
                $row = [];
                $worksheetRow->registerXPathNamespace('x', $namespace);
                foreach ($worksheetRow->xpath('./x:c') ?: [] as $cell) {
                    $attributes = $cell->attributes();
                    $reference = (string) ($attributes['r'] ?? '');
                    if (!preg_match('/^([A-Z]+)/i', $reference, $matches)) {
                        continue;
                    }

                    $column = 0;
                    foreach (str_split(strtoupper($matches[1])) as $letter) {
                        $column = $column * 26 + ord($letter) - 64;
                    }
                    $column--;

                    $cellType = (string) ($attributes['t'] ?? '');
                    $cell->registerXPathNamespace('x', $namespace);
                    if ($cellType === 'inlineStr') {
                        $parts = $cell->xpath('./x:is//x:t') ?: [];
                        $value = implode('', array_map('strval', $parts));
                    } else {
                        $cellValues = $cell->xpath('./x:v') ?: [];
                        $value = (string) ($cellValues[0] ?? '');
                        if ($cellType === 's') {
                            $value = $sharedStrings[(int) $value] ?? '';
                        }
                    }

                    $row[$column] = $value;
                }

                if ($row) {
                    ksort($row);
                    yield $row;
                }
            }
        } finally {
            $zip->close();
        }
    }

    private function normalizeExcelTime(string $value): string
    {
        if (is_numeric($value) && (float) $value >= 0 && (float) $value < 1) {
            $seconds = (int) round((float) $value * 86400) % 86400;
            return gmdate('H:i:s', $seconds);
        }

        return $value;
    }
}
