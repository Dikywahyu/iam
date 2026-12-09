<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\Absensi;
use App\Models\Kepegawaian\Karyawan;
use App\Models\Kepegawaian\RekapGaji;
use App\Models\Kepegawaian\KaryawanKeluarga;
use App\Models\Kepegawaian\KaryawanPendidikan;
use App\Models\Kepegawaian\JabatanFungsional;
use App\Models\Kepegawaian\KaryawanJabatanFungsional;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PortalSlipController extends Controller
{
    // Halaman Utama Portal (Klaim Akun atau Dashboard Slip Gaji)
    public function index()
    {
        $user = Auth::user();
        $karyawan = Karyawan::where('user_id_login', $user->id)->first();

        if (!$karyawan) {
            return view('kepegawaian.portal.klaim');
        }

        $listSlip = RekapGaji::with(['periodeGaji'])
            ->where('karyawan_id', $karyawan->id)
            ->latest()
            ->get();

        // --- HITUNG TOTAL JAM KERJA MINGGU INI (Mulai Senin) ---
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);

        $identifier = $karyawan->user_id; // Sesuaikan dengan kolom Anda

        $absensisMingguIni = Absensi::where('datauser_id', $identifier)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->orderBy('created_at', 'ASC')
            ->get();

        $totalMenitKerja = 0;
        $jamMasukSementara = null;
        $tanggalMasukSementara = null;
        $rincianHarian = [];

        foreach ($absensisMingguIni as $absen) {
            $tglAbsen = Carbon::parse($absen->created_at)->format('Y-m-d');
            
            $clockTap = !empty($absen->waktu_tap)
                ? Carbon::parse($absen->waktu_tap)->format('H:i:s')
                : Carbon::parse($absen->created_at)->format('H:i:s');

            if (in_array(strtolower(trim((string) $absen->type_absen)), ['masuk', 'in'], true)) {
                $jamMasukSementara = Carbon::parse($tglAbsen . ' ' . $clockTap);
                $tanggalMasukSementara = $tglAbsen;
            } elseif (in_array(strtolower(trim((string) $absen->type_absen)), ['keluar', 'out'], true) && $jamMasukSementara) {
                $jamKeluar = Carbon::parse($tglAbsen . ' ' . $clockTap);
                
                if ($jamKeluar->greaterThan($jamMasukSementara)) {
                    $selisihMenit = $jamMasukSementara->diffInMinutes($jamKeluar);
                    $totalMenitKerja += $selisihMenit;

                    $durasiJam = floor($selisihMenit / 60);
                    $durasiMenit = $selisihMenit % 60;

                    $rincianHarian[] = [
                        'tanggal' => Carbon::parse($tanggalMasukSementara)->translatedFormat('d M Y'),
                        'masuk'   => $jamMasukSementara->format('H:i:s'),
                        'keluar'  => $jamKeluar->format('H:i:s'),
                        'durasi'  => "{$durasiJam}j {$durasiMenit}m"
                    ];
                }
                $jamMasukSementara = null; 
            }
        }

        $totalJam = floor($totalMenitKerja / 60);
        $sisaMenit = $totalMenitKerja % 60;
        $formatJamKerja = "{$totalJam} Jam {$sisaMenit} Menit";

        // Tentukan target jam kerja: 24 jam untuk dosen, 40 jam untuk non-dosen
        // Sesuaikan 'dosen' dengan penulisan persis nama role di database Anda (case-sensitive)
        $targetJam = $user->hasRole('Dosen') ? 24 : 40;
        $targetMenitMingguan = $targetJam * 60;
        
        $persentaseCapaian = $targetMenitMingguan > 0
            ? min(100, round(($totalMenitKerja / $targetMenitMingguan) * 100))
            : 0;
        
        return view('kepegawaian.portal.dashboard', compact(
            'karyawan',
            'listSlip',
            'formatJamKerja',
            'rincianHarian',
            'persentaseCapaian',
            'targetJam' // Tambahkan ini agar terbaca di dashboard.blade.php
        ));
    }

    // Proses Klaim Akun berdasarkan Nomor Induk / NIPY
    public function prosesKlaim(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|min:2', // Bisa berupa NIPY atau Nama
        ]);
    
        $keyword = trim($request->keyword);
    
        // Cari berdasarkan NIPY persis ATAU Nama yang mengandung kata kunci (case-insensitive)
        $karyawans = Karyawan::where('user_id', 'LIKE', "%{$keyword}%")
                        ->orWhere('first_name', 'LIKE', "%{$keyword}%")
                        ->orWhere('last_name', 'LIKE', "%{$keyword}%")
                        ->get();
    
        if ($karyawans->isEmpty()) {
            return back()->with('error', 'Data karyawan tidak ditemukan berdasarkan NIPY atau Nama tersebut.');
        }
    
        // Jika ditemukan lebih dari 1 data (kembar / mirip), lempar kembali data list ke view untuk dipilih via modal
        if ($karyawans->count() > 1) {
            return back()->with('multiple_results', $karyawans)
                         ->with('warning', 'Ditemukan beberapa data yang mirip. Silakan pilih identitas Anda yang benar di bawah ini.');
        }
    
        // Jika hanya 1 data yang ditemukan
        $karyawan = $karyawans->first();
    
        if ($karyawan->user_id_login !== null) {
            return back()->with('error', 'Data karyawan ini sudah diklaim oleh akun lain.');
        }
    
        // Tautkan akun login
        $karyawan->update([
            'user_id_login' => Auth::id()
        ]);
    
        return redirect()->route('portal.slip.index')->with('success', 'Klaim akun berhasil! Silakan lengkapi data diri Anda.');
    }
    
    // Tambahan method khusus jika user memilih dari modal pilihan yang kembar
    public function konfirmasiKlaim(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawan,id',
        ]);
    
        $karyawan = Karyawan::findOrFail($request->karyawan_id);
    
        if ($karyawan->user_id_login !== null) {
            return redirect()->route('portal.slip.index')->with('error', 'Data karyawan tersebut sudah diklaim oleh akun lain.');
        }
    
        $karyawan->update([
            'user_id_login' => Auth::id()
        ]);
    
        return redirect()->route('portal.slip.index')->with('success', 'Klaim akun berhasil!');
    }

    // Halaman Edit Profil, Keluarga, & Pendidikan
    public function editProfil()
    {
        $karyawan = Karyawan::with(['keluargas', 'pendidikans', 'riwayatJabatanFungsional.jabatanFungsional'])
                        ->where('user_id_login', Auth::id())
                        ->firstOrFail();
        
        // Data master untuk pilihan dropdown di form
        $listMasterJF = JabatanFungsional::all();
    
        return view('kepegawaian.portal.edit_profil', compact('karyawan', 'listMasterJF'));
    }
    
    public function storeJabatanFungsional(Request $request)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        $request->validate([
            'jabatan_fungsional_id' => 'required|exists:jabatan_fungsional,id',
            'nomor_sk'              => 'nullable|string|max:255',
            'tmt_jabatan'           => 'nullable|date',
        ]);
    
        // Jika status baru di-set aktif, nonaktifkan riwayat jabatan sebelumnya (opsional)
        if ($request->has('is_aktif') && $request->is_aktif == 1) {
            KaryawanJabatanFungsional::where('karyawan_id', $karyawan->id)->update(['is_aktif' => false]);
        }
    
        KaryawanJabatanFungsional::create([
            'karyawan_id'           => $karyawan->id,
            'jabatan_fungsional_id' => $request->jabatan_fungsional_id,
            'nomor_sk'              => $request->nomor_sk,
            'tmt_jabatan'           => $request->tmt_jabatan,
            'is_aktif'              => $request->has('is_aktif') ? true : false,
        ]);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Riwayat jabatan fungsional berhasil ditambahkan!'
        ]);
    }
    
    // ================= KELUARGA =================
    public function updateKeluarga(Request $request, $id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        $keluarga = KaryawanKeluarga::where('id', $id)->where('karyawan_id', $karyawan->id)->firstOrFail();
    
        $keluarga->update($request->only(['nama', 'hubungan', 'pekerjaan', 'telepon']));
    
        return response()->json(['status' => 'success', 'message' => 'Data keluarga berhasil diperbarui!']);
    }
    
    public function destroyKeluarga($id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        $keluarga = KaryawanKeluarga::where('id', $id)->where('karyawan_id', $karyawan->id)->firstOrFail();
        
        $keluarga->delete();
    
        return response()->json(['status' => 'success', 'message' => 'Data keluarga berhasil dihapus!']);
    }
    
    // ================= PENDIDIKAN =================
    public function updatePendidikan(Request $request, $id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        $pendidikan = KaryawanPendidikan::where('id', $id)->where('karyawan_id', $karyawan->id)->firstOrFail();
    
        $pendidikan->update($request->only(['jenjang', 'nama_institusi', 'jurusan', 'tahun_lulus']));
    
        return response()->json(['status' => 'success', 'message' => 'Riwayat pendidikan berhasil diperbarui!']);
    }
    
    public function destroyPendidikan($id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        $pendidikan = KaryawanPendidikan::where('id', $id)->where('karyawan_id', $karyawan->id)->firstOrFail();
        
        $pendidikan->delete();
    
        return response()->json(['status' => 'success', 'message' => 'Riwayat pendidikan berhasil dihapus!']);
    }
    
    // Proses Update Riwayat Jabatan Fungsional
    public function updateJabatanFungsional(Request $request, $id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        $riwayat = KaryawanJabatanFungsional::where('id', $id)
                        ->where('karyawan_id', $karyawan->id)
                        ->firstOrFail();
    
        $request->validate([
            'jabatan_fungsional_id' => 'required|exists:jabatan_fungsional,id',
            'nomor_sk'              => 'nullable|string|max:255',
            'tmt_jabatan'           => 'nullable|date',
        ]);
    
        if ($request->has('is_aktif') && $request->is_aktif == 1) {
            KaryawanJabatanFungsional::where('karyawan_id', $karyawan->id)->update(['is_aktif' => false]);
        }
    
        $riwayat->update([
            'jabatan_fungsional_id' => $request->jabatan_fungsional_id,
            'nomor_sk'              => $request->nomor_sk,
            'tmt_jabatan'           => $request->tmt_jabatan,
            'is_aktif'              => $request->has('is_aktif') ? true : false,
        ]);
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Riwayat jabatan fungsional berhasil diperbarui!'
        ]);
    }
    
    // Proses Hapus Riwayat Jabatan Fungsional
    public function destroyJabatanFungsional($id)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        $riwayat = KaryawanJabatanFungsional::where('id', $id)
                        ->where('karyawan_id', $karyawan->id)
                        ->firstOrFail();
    
        $riwayat->delete();
    
        return response()->json([
            'status'  => 'success',
            'message' => 'Riwayat jabatan fungsional berhasil dihapus!'
        ]);
    }

    public function updateProfil(Request $request)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        $karyawan->update($request->only([
            'first_name', 'last_name', 'gender', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'phone', 'email', 'status_nikah','nidn','nuptk'
        ]));

        return back()->with('success', 'Data diri berhasil diperbarui.');
    }

    // Tambah Data Keluarga (menggunakan model KaryawanKeluarga)
    public function storeKeluarga(Request $request)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        KaryawanKeluarga::create([
            'karyawan_id' => $karyawan->id,
            'nama'        => $request->nama,
            'hubungan'    => $request->hubungan,
            'pekerjaan'   => $request->pekerjaan,
            'telepon'     => $request->telepon,
        ]);

        return back()->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    // Tambah Data Pendidikan (menggunakan model KaryawanPendidikan)
    public function storePendidikan(Request $request)
    {
        $karyawan = Karyawan::where('user_id_login', Auth::id())->firstOrFail();
        
        KaryawanPendidikan::create([
            'karyawan_id'    => $karyawan->id,
            'jenjang'        => $request->jenjang,
            'nama_institusi' => $request->nama_institusi,
            'jurusan'        => $request->jurusan,
            'tahun_lulus'    => $request->tahun_lulus,
        ]);

        return back()->with('success', 'Data pendidikan berhasil ditambahkan.');
    }
}