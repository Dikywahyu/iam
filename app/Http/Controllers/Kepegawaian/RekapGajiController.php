<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\RekapGaji;
use App\Models\Kepegawaian\DetailGajiPeriode;
use App\Models\Kepegawaian\GajiKaryawanPeriode;
use App\Models\Kepegawaian\Karyawan;
use App\Models\Kepegawaian\KomponenGaji;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\DB;

class RekapGajiController extends Controller
{
    // Fungsi bantuan untuk memperpendek ID
    private function encodeId($id)
    {
        // Menggabungkan ID dengan salt rahasia, lalu di-base64 dan diset agar URL-safe
        $salted = $id . '|' . config('app.key');
        return rtrim(strtr(base64_encode($salted), '+/', '-_'), '=');
    }
    
    private function decodeId($hash)
    {
        try {
            $decoded = base64_decode(strtr($hash, '-_', '+/'));
            $parts = explode('|', $decoded);
            if (count($parts) === 2 && $parts[1] === config('app.key')) {
                return (int) $parts[0];
            }
        } catch (\Exception $e) {
            // Jika hash dipalsukan
        }
        return null;
    }
    
    private function canEditKomponen(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        $roles = $user->getRoleNames()->map(fn ($r) => strtolower(trim((string) $r)))->toArray();
        return !empty(array_intersect($roles, ['super admin', 'super-admin', 'bauk', 'kepegawaian']));
    }

    public function index()
    {
        $canEditKomponen = $this->canEditKomponen();
        return view('kepegawaian.rekap_gaji.index', compact('canEditKomponen'));
    }
    
    public function getStatistik(Request $request)
    {
        $query = RekapGaji::query();
    
        if ($request->has('periode_gaji_id') && !empty($request->periode_gaji_id)) {
            $query->where('periode_gaji_id', $request->periode_gaji_id);
        }
    
        if ($request->has('karyawan_id') && !empty($request->karyawan_id)) {
            $query->where('karyawan_id', $request->karyawan_id);
        }
    
        $totalPegawai = $query->count();
        $totalTunjangan = $query->sum(DB::raw('gaji_pokok + total_tunjangan'));
        $totalPotongan = $query->sum('total_potongan');
        $totalGajiBersih = $query->sum('gaji_bersih');
    
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_pegawai'    => $totalPegawai,
                'total_tunjangan'  => $totalTunjangan,
                'total_potongan'   => $totalPotongan,
                'total_gaji_bersih'=> $totalGajiBersih,
            ]
        ]);
    }
    
    public function getData(Request $request)
    {
        $query = RekapGaji::with(['periodeGaji', 'karyawan.user']);
    
        // Filter berdasarkan Periode Gaji jika dipilih
        if ($request->has('periode_gaji_id') && !empty($request->periode_gaji_id)) {
            $query->where('periode_gaji_id', $request->periode_gaji_id);
        }
    
        // Filter berdasarkan Karyawan jika dipilih
        if ($request->has('karyawan_id') && !empty($request->karyawan_id)) {
            $query->where('karyawan_id', $request->karyawan_id);
        }
    
        $data = $query->latest()->get()->map(function($item) {
            $phone = $item->karyawan?->phone ?: ($item->karyawan?->user?->phone ?? null);
            return [
                'id' => $item->id,
                'hash_id' => $this->encodeId($item->id), // Menggunakan hash ID pendek yang sudah dibuat sebelumnya
                'periode_gaji' => $item->periodeGaji,
                'karyawan' => $item->karyawan,
                'phone' => $phone,
                'gaji_pokok' => $item->gaji_pokok,
                'total_tunjangan' => $item->total_tunjangan,
                'total_potongan' => $item->total_potongan,
                'gaji_bersih' => $item->gaji_bersih,
                'status_pembayaran' => $item->status_pembayaran,
            ];
        });
    
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    /**
     * Proses hitung otomatis (Generate Rekap) berdasarkan Periode Gaji
     */
    public function generateRekap(Request $request)
    {
        $request->validate([
            'periode_gaji_id' => 'required|exists:periode_gaji,id'
        ]);
    
        $periodeId = $request->periode_gaji_id;
        
        $inputsPerKaryawan = GajiKaryawanPeriode::where('periode_gaji_id', $periodeId)
            ->with(['komponenGaji'])
            ->get()
            ->groupBy('karyawan_id');
    
        if ($inputsPerKaryawan->isEmpty()) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Tidak ada data input komponen gaji untuk periode ini.'
            ], 422);
        }
    
        DB::beginTransaction();
        try {
            foreach ($inputsPerKaryawan as $karyawanId => $inputs) {
                $totalTunjangan = 0;
                $totalPotongan = 0;
                $gajiPokok = 0;
    
                $rekapLama = RekapGaji::where('periode_gaji_id', $periodeId)->where('karyawan_id', $karyawanId)->first();
                if ($rekapLama) {
                    DetailGajiPeriode::where('rekap_gaji_id', $rekapLama->id)->delete();
                    $rekapLama->delete();
                }
    
                $rekap = RekapGaji::create([
                    'periode_gaji_id'   => $periodeId,
                    'karyawan_id'       => $karyawanId,
                    'gaji_pokok'        => $gajiPokok,
                    'status_pembayaran' => 'pending'
                ]);
    
                $calculatedDetails = [];
    
                foreach ($inputs as $input) {
                    $komponen = $input->komponenGaji;
                    if (!$komponen) continue;
    
                    $nominalFinal = 0;
                    
                    // Normalisasi string tipe kalkulasi (menghindari error huruf besar/kecil)
                    $calcType = strtolower(trim($komponen->calculation_type ?? ''));
    
                    if ($calcType === 'fix') {
                        $nominalFinal = (float) ($input->nilai_variabel ?? 0);
                    } elseif ($calcType === 'formula') {
                        
                        // Pastikan formula terbaca sebagai array (berjaga-jaga jika di model belum di-cast)
                        $formula = is_string($komponen->formula) 
                            ? json_decode($komponen->formula, true) 
                            : $komponen->formula;
    
                        if (is_array($formula)) {
                            $actualValue = (float) ($input->nilai_variabel ?? 0);
                            $formulaType = $formula['type'] ?? '';
    
                            // Penentuan base_rate (mendukung string "amount" yang mengambil dari nominal master komponen)
                            $baseRate = 0;
                            if (isset($formula['base_rate']) && $formula['base_rate'] === 'amount') {
                                $baseRate = (float) ($komponen->amount ?? 0);
                            } elseif (is_numeric($formula['base_rate'] ?? null)) {
                                $baseRate = (float) $formula['base_rate'];
                            }
    
                            if ($formulaType === 'cond_multiplier') {
                                $limit = (float) ($formula['limit'] ?? 0);
                                $excessRate = (float) ($formula['excess_rate'] ?? 0);
                                
                                if ($actualValue <= $limit) {
                                    $nominalFinal = $actualValue * $baseRate;
                                } else {
                                    $normalPart = $limit * $baseRate;
                                    $excessPart = ($actualValue - $limit) * $excessRate;
                                    $nominalFinal = $normalPart + $excessPart;
                                }
                            } 
                            // Tambahan: Logika untuk perkalian biasa (misal input nilai "6" dikali base rate)
                            elseif ($formulaType === 'multiplier') {
                                $nominalFinal = $actualValue * $baseRate;
                            }
                        }
                    }
    
                    if ($komponen->type == 'tunjangan') {
                        $totalTunjangan += $nominalFinal;
                    } else {
                        $totalPotongan += $nominalFinal;
                    }
    
                    $calculatedDetails[] = [
                        'rekap_gaji_id'    => $rekap->id,
                        'komponen_gaji_id' => $komponen->id,
                        'nominal'          => $nominalFinal,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ];
                }
    
                if (!empty($calculatedDetails)) {
                    DetailGajiPeriode::insert($calculatedDetails);
                }
    
                $gajiBersih = ($gajiPokok + $totalTunjangan) - $totalPotongan;
    
                $rekap->update([
                    'total_tunjangan' => $totalTunjangan,
                    'total_potongan'  => $totalPotongan,
                    'gaji_bersih'     => $gajiBersih > 0 ? $gajiBersih : 0
                ]);
            }
    
            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Rekapitulasi gaji berhasil digenerate!']);
    
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function cetakSlip($hashId)
    {
        try {
            // Dekripsi hash kembali menjadi ID asli
            $id = $this->decodeId($hashId);
        } catch (DecryptException $e) {
            // Jika URL dipalsukan / tidak valid, tampilkan 404
            abort(404, 'Halaman tidak valid.');
        }
    
        $slip = RekapGaji::with(['periodeGaji', 'karyawan.unitKerja', 'detailGajiPeriodes.komponenGaji'])
            ->findOrFail($id);

        if ($slip->status_pembayaran !== 'paid' && !$this->canEditKomponen()) {
            abort(403, 'Slip gaji belum disetujui (ACC) oleh Kepegawaian/BAUK.');
        }

        return view('kepegawaian.rekap_gaji.slip', compact('slip'));
    }

    public function destroy($id)
    {
        $rekap = RekapGaji::find($id);
        if (!$rekap) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $rekap->delete(); // Detail akan terhapus otomatis karena cascade di migrasi
        return response()->json(['status' => 'success', 'message' => 'Rekap gaji berhasil dihapus!']);
    }

    /**
     * Endpoint khusus untuk Debugging Rekapitulasi per Karyawan
     */
    public function debugRekap($periodeId, $idUser)
    {
        $karyawan = Karyawan::where('id_user', $idUser)->first();
        
        if (!$karyawan) {
            return response()->json(['error' => "Karyawan dengan ID User {$idUser} tidak ditemukan."]);
        }
    
        $inputs = GajiKaryawanPeriode::where('periode_gaji_id', $periodeId)
            ->where('karyawan_id', $karyawan->id)
            ->with(['komponenGaji'])
            ->get();
    
        if ($inputs->isEmpty()) {
            return response()->json([
                'error' => "Karyawan {$karyawan->first_name} ditemukan, tapi TIDAK ADA input gaji sama sekali di periode {$periodeId}."
            ]);
        }
    
        $debugLog = [];
        $totalGajiBersih = 0;
    
        foreach ($inputs as $input) {
            $komponen = $input->komponenGaji;
            if (!$komponen) continue;
    
            $calcType = strtolower(trim($komponen->calculation_type ?? ''));
            $nominalFinal = 0;
            $catatan = "Sukses terhitung.";
            $formulaDecode = null;
            $baseRateDipakai = 0;
    
            if ($calcType === 'fix') {
                $nominalFinal = (float) ($input->nilai_variabel ?? 0);
                $catatan = "Menggunakan metode FIX. Nilai diambil langsung dari input: {$nominalFinal}";
            } 
            elseif ($calcType === 'formula') {
                $formulaDecode = is_string($komponen->formula) 
                    ? json_decode($komponen->formula, true) 
                    : $komponen->formula;
    
                if (!is_array($formulaDecode)) {
                    $catatan = "GAGAL: Tipe formula, tapi isi kolom 'formula' kosong atau JSON tidak valid.";
                } else {
                    $actualValue = (float) ($input->nilai_variabel ?? 0);
                    $formulaType = $formulaDecode['type'] ?? 'TIDAK_ADA_TYPE';
    
                    if (isset($formulaDecode['base_rate']) && $formulaDecode['base_rate'] === 'amount') {
                        $baseRateDipakai = (float) ($komponen->amount ?? 0);
                        if ($baseRateDipakai == 0) {
                            $catatan = "PERINGATAN: Base rate di-set 'amount', tapi nominal kolom 'amount' pada tabel komponen_gaji = 0 atau kosong.";
                        }
                    } else {
                        $baseRateDipakai = (float) ($formulaDecode['base_rate'] ?? 0);
                    }
    
                    if ($formulaType === 'cond_multiplier') {
                        $limit = (float) ($formulaDecode['limit'] ?? 0);
                        $excessRate = (float) ($formulaDecode['excess_rate'] ?? 0);
                        
                        if ($actualValue <= $limit) {
                            $nominalFinal = $actualValue * $baseRateDipakai;
                            $catatan = "Formula cond_multiplier: {$actualValue} (input) <= {$limit} (limit). Hitungan: {$actualValue} * {$baseRateDipakai} = {$nominalFinal}";
                        } else {
                            $normalPart = $limit * $baseRateDipakai;
                            $excessPart = ($actualValue - $limit) * $excessRate;
                            $nominalFinal = $normalPart + $excessPart;
                            $catatan = "Formula cond_multiplier LEBIH limit. Normal ({$limit}*{$baseRateDipakai}) + Lebih ({$actualValue}-{$limit})*{$excessRate} = {$nominalFinal}";
                        }
                    } elseif ($formulaType === 'multiplier' || $formulaType === 'TIDAK_ADA_TYPE') {
                        $nominalFinal = $actualValue * $baseRateDipakai;
                        $catatan = "Formula standar (multiplier): {$actualValue} (input) * {$baseRateDipakai} (base_rate) = {$nominalFinal}";
                    } else {
                        $catatan = "GAGAL: Tipe formula JSON '{$formulaType}' tidak dikenali oleh sistem.";
                    }
                }
            } else {
                $catatan = "GAGAL: Metode kalkulasi '{$komponen->calculation_type}' tidak dikenali.";
            }
    
            $debugLog[] = [
                '1_nama_komponen' => $komponen->nama,
                '2_kode'          => $komponen->kode,
                '3_tipe_kalkulasi'=> $komponen->calculation_type,
                '4_nilai_input'   => (float) $input->nilai_variabel,
                '5_master_amount' => (float) $komponen->amount,
                '6_json_formula'  => $formulaDecode,
                '7_base_rate_act' => $baseRateDipakai,
                '8_NOMINAL_FINAL' => $nominalFinal,
                '9_KESIMPULAN'    => $catatan,
            ];
    
            $totalGajiBersih += $nominalFinal;
        }
    
        return response()->json([
            'karyawan'      => $karyawan->first_name . ' ' . $karyawan->last_name,
            'id_user'       => $karyawan->id_user,
            'total_gaji'    => $totalGajiBersih,
            'penjabaran'    => $debugLog
        ], 200, [], JSON_PRETTY_PRINT);
    }

    private function formatWaTemplate(RekapGaji $rekap, string $template): string
    {
        $nama = $rekap->karyawan
            ? trim($rekap->karyawan->first_name . ' ' . ($rekap->karyawan->last_name ?? ''))
            : 'Bapak/Ibu Pegawai';
        $periode = $rekap->periodeGaji->nama ?? '-';
        $hashId = $this->encodeId($rekap->id);
        $linkSlip = url('/kepegawaian/rekap-gaji/' . $hashId . '/slip');
        $linkPortal = route('portal.slip.index');

        $replacements = [
            '{nama}'            => $nama,
            '{periode}'         => $periode,
            '{gaji_pokok}'      => 'Rp ' . number_format((float) $rekap->gaji_pokok, 0, ',', '.'),
            '{total_tunjangan}' => 'Rp ' . number_format((float) $rekap->total_tunjangan, 0, ',', '.'),
            '{total_potongan}'  => 'Rp ' . number_format((float) $rekap->total_potongan, 0, ',', '.'),
            '{gaji_bersih}'     => 'Rp ' . number_format((float) $rekap->gaji_bersih, 0, ',', '.'),
            '{status}'          => strtoupper((string) ($rekap->status_pembayaran ?? 'pending')),
            '{link_slip}'       => $linkSlip,
            '{link_portal}'     => $linkPortal,
        ];

        return strtr($template, $replacements);
    }

    /**
     * Kirim notifikasi WhatsApp secara massal (bulk) untuk baris Rekap Gaji yang dipilih.
     */
    public function sendWaBulk(Request $request)
    {
        $validated = $request->validate([
            'rekap_ids'        => 'required|array|min:1',
            'rekap_ids.*'      => 'integer|exists:rekap_gaji,id',
            'message_template' => 'required|string|max:3000',
            'api_key'          => 'nullable|string|max:255',
        ], [
            'rekap_ids.required'        => 'Pilih minimal 1 baris data rekap gaji terlebih dahulu.',
            'message_template.required' => 'Template pesan WhatsApp wajib diisi.',
        ]);

        $rekaps = RekapGaji::with(['periodeGaji', 'karyawan.user'])
            ->whereIn('id', $validated['rekap_ids'])
            ->get();

        $messages = [];
        $skipped = [];

        foreach ($rekaps as $rekap) {
            $nama = $rekap->karyawan
                ? trim($rekap->karyawan->first_name . ' ' . ($rekap->karyawan->last_name ?? ''))
                : 'Pegawai #' . $rekap->id;
            $rawPhone = $rekap->karyawan?->phone ?: ($rekap->karyawan?->user?->phone ?? null);
            $normalizedPhone = WhatsAppService::normalizePhone($rawPhone);

            if (!$normalizedPhone) {
                $skipped[] = $nama;
                continue;
            }

            $messages[] = [
                'to'       => $normalizedPhone,
                'message'  => $this->formatWaTemplate($rekap, $validated['message_template']),
                'priority' => 'bulk',
            ];
        }

        if (empty($messages)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tidak ada nomor WhatsApp valid pada baris yang dipilih (' . count($skipped) . ' pegawai belum memiliki nomor HP).',
            ], 422);
        }

        try {
            $res = WhatsAppService::sendBulk($messages, 'bulk', $validated['api_key'] ?? null);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghubungi server WA API: ' . $e->getMessage(),
            ], 500);
        }

        if (!$res['success']) {
            return response()->json([
                'status'  => 'error',
                'message' => $res['message'],
            ], $res['status'] >= 400 ? $res['status'] : 500);
        }

        $skippedNote = count($skipped) > 0
            ? ' (' . count($skipped) . ' baris dilewati karena nomor HP kosong/tidak valid: ' . implode(', ', array_slice($skipped, 0, 5)) . (count($skipped) > 5 ? ', ...' : '') . ')'
            : '';

        return response()->json([
            'status'        => 'success',
            'message'       => $res['message'] . $skippedNote,
            'queued_count'  => $res['queued_count'] ?? count($messages),
            'skipped_count' => count($skipped),
        ]);
    }

    /**
     * Kirim notifikasi WhatsApp secara manual (single message) melalui WA API.
     */
    public function sendWaManual(Request $request)
    {
        $validated = $request->validate([
            'to'      => 'required|string|max:30',
            'message' => 'required|string|max:3000',
            'api_key' => 'nullable|string|max:255',
        ], [
            'to.required'      => 'Nomor WhatsApp tujuan wajib diisi.',
            'message.required' => 'Isi pesan WhatsApp wajib diisi.',
        ]);

        try {
            $res = WhatsAppService::sendSingle(
                $validated['to'],
                $validated['message'],
                'otp',
                $validated['api_key'] ?? null
            );
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghubungi server WA API: ' . $e->getMessage(),
            ], 500);
        }

        if (!$res['success']) {
            return response()->json([
                'status'  => 'error',
                'message' => $res['message'],
            ], $res['status'] >= 400 ? $res['status'] : 500);
        }

        return response()->json([
            'status'  => 'success',
            'message' => $res['message'],
            'data'    => $res['data'] ?? null,
        ]);
    }

    /**
     * Ambil daftar komponen gaji yang terhubung dengan RekapGaji tertentu (khusus Super Admin, BAUK, Kepegawaian).
     */
    public function getKomponen($id)
    {
        if (!$this->canEditKomponen()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $rekap = RekapGaji::with(['periodeGaji', 'karyawan'])->findOrFail($id);

        $inputs = GajiKaryawanPeriode::with('komponenGaji')
            ->where('periode_gaji_id', $rekap->periode_gaji_id)
            ->where('karyawan_id', $rekap->karyawan_id)
            ->get()
            ->map(fn ($item) => [
                'id'               => $item->id,
                'komponen_gaji_id' => $item->komponen_gaji_id,
                'nama'             => $item->komponenGaji?->nama ?? '-',
                'type'             => $item->komponenGaji?->type ?? 'tunjangan',
                'calculation_type' => $item->komponenGaji?->calculation_type ?? 'fix',
                'nilai_variabel'   => (float) ($item->nilai_variabel ?? 0),
            ]);

        $masterKomponen = KomponenGaji::orderBy('nama')->get(['id', 'nama', 'type', 'calculation_type']);

        $namaKaryawan = $rekap->karyawan
            ? trim($rekap->karyawan->first_name . ' ' . ($rekap->karyawan->last_name ?? ''))
            : '-';

        return response()->json([
            'status' => 'success',
            'data'   => [
                'rekap_id'     => $rekap->id,
                'karyawan'     => $namaKaryawan,
                'periode'      => $rekap->periodeGaji?->nama ?? '-',
                'items'        => $inputs,
                'all_komponen' => $masterKomponen,
            ],
        ]);
    }

    /**
     * Simpan perubahan komponen gaji & hitung ulang RekapGaji karyawan terkait.
     */
    public function updateKomponen(Request $request, $id)
    {
        if (!$this->canEditKomponen()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $rekap = RekapGaji::findOrFail($id);

        $validated = $request->validate([
            'items'                    => 'nullable|array',
            'items.*.komponen_gaji_id' => 'required|integer|exists:komponen_gaji,id',
            'items.*.nilai_variabel'   => 'required|numeric',
        ]);

        $items = collect($validated['items'] ?? [])->unique('komponen_gaji_id')->values();

        DB::transaction(function () use ($rekap, $items) {
            $keepKomponenIds = $items->pluck('komponen_gaji_id')->map(fn ($v) => (int) $v)->all();

            GajiKaryawanPeriode::where('periode_gaji_id', $rekap->periode_gaji_id)
                ->where('karyawan_id', $rekap->karyawan_id)
                ->when(!empty($keepKomponenIds), fn ($q) => $q->whereNotIn('komponen_gaji_id', $keepKomponenIds))
                ->when(empty($keepKomponenIds), fn ($q) => $q)
                ->delete();

            foreach ($items as $item) {
                GajiKaryawanPeriode::updateOrCreate(
                    [
                        'periode_gaji_id'  => $rekap->periode_gaji_id,
                        'karyawan_id'      => $rekap->karyawan_id,
                        'komponen_gaji_id' => $item['komponen_gaji_id'],
                    ],
                    [
                        'nilai_variabel' => $item['nilai_variabel'],
                    ]
                );
            }

            // Hitung ulang DetailGajiPeriode & RekapGaji untuk karyawan ini
            DetailGajiPeriode::where('rekap_gaji_id', $rekap->id)->delete();

            $inputs = GajiKaryawanPeriode::where('periode_gaji_id', $rekap->periode_gaji_id)
                ->where('karyawan_id', $rekap->karyawan_id)
                ->with('komponenGaji')
                ->get();

            $totalTunjangan = 0;
            $totalPotongan = 0;
            $calculatedDetails = [];

            foreach ($inputs as $input) {
                $komponen = $input->komponenGaji;
                if (!$komponen) {
                    continue;
                }

                $nominalFinal = 0;
                $calcType = strtolower(trim($komponen->calculation_type ?? ''));

                if ($calcType === 'fix') {
                    $nominalFinal = (float) ($input->nilai_variabel ?? 0);
                } elseif ($calcType === 'formula') {
                    $formula = is_string($komponen->formula)
                        ? json_decode($komponen->formula, true)
                        : $komponen->formula;

                    if (is_array($formula)) {
                        $actualValue = (float) ($input->nilai_variabel ?? 0);
                        $formulaType = $formula['type'] ?? '';

                        $baseRate = 0;
                        if (isset($formula['base_rate']) && $formula['base_rate'] === 'amount') {
                            $baseRate = (float) ($komponen->amount ?? 0);
                        } elseif (is_numeric($formula['base_rate'] ?? null)) {
                            $baseRate = (float) $formula['base_rate'];
                        }

                        if ($formulaType === 'cond_multiplier') {
                            $limit = (float) ($formula['limit'] ?? 0);
                            $excessRate = (float) ($formula['excess_rate'] ?? 0);
                            $nominalFinal = $actualValue <= $limit
                                ? $actualValue * $baseRate
                                : ($limit * $baseRate) + (($actualValue - $limit) * $excessRate);
                        } elseif ($formulaType === 'multiplier') {
                            $nominalFinal = $actualValue * $baseRate;
                        }
                    }
                }

                if ($komponen->type === 'tunjangan') {
                    $totalTunjangan += $nominalFinal;
                } else {
                    $totalPotongan += $nominalFinal;
                }

                $calculatedDetails[] = [
                    'rekap_gaji_id'    => $rekap->id,
                    'komponen_gaji_id' => $komponen->id,
                    'nominal'          => $nominalFinal,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ];
            }

            if (!empty($calculatedDetails)) {
                DetailGajiPeriode::insert($calculatedDetails);
            }

            $gajiBersih = ((float) $rekap->gaji_pokok + $totalTunjangan) - $totalPotongan;
            $rekap->update([
                'total_tunjangan' => $totalTunjangan,
                'total_potongan'  => $totalPotongan,
                'gaji_bersih'     => $gajiBersih > 0 ? $gajiBersih : 0,
            ]);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Komponen gaji berhasil diperbarui & rekap dihitung ulang!',
        ]);
    }

    /**
     * ACC Massal Rekap & Slip Gaji (ubah status menjadi paid agar tampil di Portal Gaji karyawan).
     */
    public function accBulk(Request $request)
    {
        if (!$this->canEditKomponen()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'rekap_ids'   => 'required|array|min:1',
            'rekap_ids.*' => 'integer|exists:rekap_gaji,id',
        ], [
            'rekap_ids.required' => 'Pilih minimal 1 baris data rekap gaji untuk di-ACC.',
        ]);

        $updated = RekapGaji::whereIn('id', $validated['rekap_ids'])
            ->update(['status_pembayaran' => 'paid']);

        return response()->json([
            'status'  => 'success',
            'message' => "Berhasil ACC massal {$updated} slip gaji. Slip kini dapat dilihat oleh karyawan.",
            'updated' => $updated,
        ]);
    }

    /**
     * Hapus / Reset seluruh Rekap & Slip Gaji pada periode tertentu (opsional ikut hapus input komponen).
     */
    public function destroyByPeriode(Request $request)
    {
        if (!$this->canEditKomponen()) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'periode_gaji_id'  => 'required|integer|exists:periode_gaji,id',
            'delete_inputs'    => 'nullable|boolean',
        ], [
            'periode_gaji_id.required' => 'Pilih periode gaji yang akan dihapus.',
        ]);

        $periodeId = (int) $validated['periode_gaji_id'];
        $deleteInputs = !empty($validated['delete_inputs']);

        $deletedRekap = 0;
        $deletedInputs = 0;

        DB::transaction(function () use ($periodeId, $deleteInputs, &$deletedRekap, &$deletedInputs) {
            $rekapIds = RekapGaji::where('periode_gaji_id', $periodeId)->pluck('id');
            if ($rekapIds->isNotEmpty()) {
                DetailGajiPeriode::whereIn('rekap_gaji_id', $rekapIds)->delete();
                $deletedRekap = RekapGaji::whereIn('id', $rekapIds)->delete();
            }

            if ($deleteInputs) {
                $deletedInputs = GajiKaryawanPeriode::where('periode_gaji_id', $periodeId)->delete();
            }
        });

        $extraMsg = $deleteInputs ? " beserta {$deletedInputs} data input komponen" : '';

        return response()->json([
            'status'  => 'success',
            'message' => "Berhasil mereset {$deletedRekap} data rekap gaji{$extraMsg} pada periode terpilih.",
        ]);
    }

    /**
     * ACC (Setujui) massal semua rekap gaji pada periode tertentu.
     */
    public function accByPeriode(Request $request)
    {
        if (!$this->canEditKomponen()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak memiliki akses untuk menyetujui rekap gaji.',
            ], 403);
        }

        $request->validate([
            'periode_gaji_id' => 'required|integer|exists:periode_gaji,id',
        ]);

        $periodeId = $request->periode_gaji_id;

        $updated = RekapGaji::where('periode_gaji_id', $periodeId)
            ->where('status_pembayaran', '!=', 'paid')
            ->update(['status_pembayaran' => 'paid']);

        return response()->json([
            'status'  => 'success',
            'message' => "Berhasil menyetujui (ACC) {$updated} data rekap gaji pada periode terpilih.",
        ]);
    }
}