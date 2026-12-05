<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\RekapGaji;
use App\Models\Kepegawaian\DetailGajiPeriode;
use App\Models\Kepegawaian\GajiKaryawanPeriode;
use App\Models\Kepegawaian\Karyawan;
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
    
    public function index()
    {
        return view('kepegawaian.rekap_gaji.index');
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
        $query = RekapGaji::with(['periodeGaji', 'karyawan']);
    
        // Filter berdasarkan Periode Gaji jika dipilih
        if ($request->has('periode_gaji_id') && !empty($request->periode_gaji_id)) {
            $query->where('periode_gaji_id', $request->periode_gaji_id);
        }
    
        // Filter berdasarkan Karyawan jika dipilih
        if ($request->has('karyawan_id') && !empty($request->karyawan_id)) {
            $query->where('karyawan_id', $request->karyawan_id);
        }
    
        $data = $query->latest()->get()->map(function($item) {
            return [
                'id' => $item->id,
                'hash_id' => $this->encodeId($item->id), // Menggunakan hash ID pendek yang sudah dibuat sebelumnya
                'periode_gaji' => $item->periodeGaji,
                'karyawan' => $item->karyawan,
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
}