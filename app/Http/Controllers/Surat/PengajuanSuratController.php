<?php

namespace App\Http\Controllers\Surat;

use App\Http\Controllers\Controller;
use App\Models\Surat\PengajuanSurat;
use App\Models\Surat\JenisSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanSuratController extends Controller
{
    /**
     * Menampilkan daftar pengajuan untuk DataTable
     */
    public function index()
    {
        // Mengambil data dengan relasi jenisSurat dan user
        $data = PengajuanSurat::with(['jenisSurat', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $data]);
    }

    /**
     * Menyimpan pengajuan surat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat_id' => 'required',
            'data_input'     => 'required|array', // Validasi inputan dinamis
        ]);

        try {
            $pengajuan = PengajuanSurat::create([
                'user_id'        => Auth::id(), // Menggunakan ID user yang login
                'jenis_surat_id' => $request->jenis_surat_id,
                'data_input'     => $request->data_input, // Langsung simpan array ke JSON
                'status'         => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan surat berhasil dikirim!',
                'data'    => $pengajuan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengambil detail pengajuan (untuk modal periksa admin)
     */
    public function show(PengajuanSurat $pengajuan)
    {
        // Laravel sudah otomatis mencari data berdasarkan Hashid tadi
        // Kita tinggal load relasinya agar data user & jenis surat ikut tampil
        $pengajuan->load(['jenisSurat', 'user']);

        return response()->json([
            'success' => true,
            'data'    => $pengajuan
        ]);
    }

    /**
     * Membatalkan pengajuan (Hanya jika masih pending)
     */
    public function destroy($id)
    {
        $pengajuan = PengajuanSurat::findByHashid($id);

        if (!$pengajuan->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Surat sudah diproses dan tidak bisa dibatalkan.'
            ], 422);
        }

        $pengajuan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dihapus.'
        ]);
    }

    /**
     * Finalisasi: Setujui Pengajuan & Generate Nomor Surat
     */
    public function setujui(
        Request $request,
        $id
    ) {
        // Jika tidak pakai Route Model Binding otomatis:
        $idAsli = PengajuanSurat::decodeHashid($id);
        $pengajuan = PengajuanSurat::find($idAsli);

        // Otomatis mengenali $pengajuan berdasarkan Hashid di URL
        if (!$pengajuan->isPending()) {
            return response()->json(['message' => 'Status bukan pending', 'data' => $pengajuan->isPending()], 422);
        }

        try {
            return DB::transaction(function () use ($pengajuan, $request) {
                $jenis = $pengajuan->jenisSurat;

                // 1. Hitung urutan nomor berdasarkan tahun ini
                $year = date('Y');
                $count = PengajuanSurat::whereYear('created_at', $year)
                    ->whereNotNull('nomor_surat')
                    ->count() + 1;

                $noUrut = sprintf("%03d", $count);
                $monthRomawi = $this->getRomawi(date('n'));

                // 2. Mapping format nomor surat
                $map = [
                    '{no}'    => $noUrut,
                    '{kode}'  => $jenis->kode_surat,
                    '{month}' => $monthRomawi,
                    '{year}'  => $year,
                ];

                $nomorFinal = str_replace(array_keys($map), array_values($map), $jenis->format_nomor_surat);

                // 3. Update status dan simpan nomor
                $pengajuan->update([
                    'status'        => 'disetujui',
                    'nomor_surat'   => $nomorFinal,
                    'catatan_admin' => $request->catatan_admin,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Surat disetujui dengan nomor: ' . $nomorFinal
                ]);
            });
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Helper Romawi untuk Bulan
     */
    private function getRomawi($month)
    {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        return $map[$month] ?? 'I';
    }

    public function tolak(Request $request, $id)
    {
        $request->validate(['catatan_admin' => 'required']);

        $idAsli = PengajuanSurat::decodeHashid($id);
        $pengajuan = PengajuanSurat::find($idAsli);

        $pengajuan->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan surat telah ditolak.'
        ]);
    }

    public function download($id)
    {
        // 1. Decode Hashid ke ID asli
        $idAsli = PengajuanSurat::decodeHashid($id);

        // 2. Ambil data pengajuan beserta relasi Jenis Surat dan User
        $pengajuan = PengajuanSurat::with(['jenisSurat', 'user'])->find($idAsli);

        // 3. Validasi: Pastikan data ada dan statusnya sudah disetujui
        if (!$pengajuan || !$pengajuan->isDisetujui()) {
            return abort(404, 'Surat belum disetujui atau tidak ditemukan.');
        }

        // 4. Penentuan Path View secara Dinamis
        // Kita ambil dari kolom 'file_template' yang ada di tabel jenis_surats
        $viewPath = $pengajuan->jenisSurat->file_template;

        // Fallback logic: Jika kolom di DB kosong atau file tidak ada di storage
        if (!$viewPath || !view()->exists($viewPath)) {
            // Coba cari template berdasarkan kode_surat (misal: surat.templates.skak)
            $fallbackPath = 'surat.templates.' . strtolower($pengajuan->jenisSurat->kode_surat);

            // Jika fallback juga tidak ada, gunakan template default sistem
            $viewPath = view()->exists($fallbackPath) ? $fallbackPath : 'surat.pengajuan-surat.pdf-template';
        }

        // 5. Siapkan data untuk dikirim ke view PDF
        $data = [
            'nomor_surat' => $pengajuan->nomor_surat,
            'nama_user'   => $pengajuan->user->name,
            'nim'         => $pengajuan->user->username ?? '-', // Sesuaikan kolom NIM di tabel user Anda
            'tgl_ttd'     => $pengajuan->updated_at ? $pengajuan->updated_at->format('d F Y') : now()->format('d F Y'),
            'nama_surat'  => $pengajuan->jenisSurat->nama_surat,
            'isi_data'    => $pengajuan->data_input, // Array hasil cast JSON
        ];

        // 6. Generate PDF
        $pdf = Pdf::loadView($viewPath, $data)
            ->setPaper('a4', 'portrait');

        // 7. Stream ke Browser (Tab Baru)
        $filename = 'Surat-' . str_replace('/', '-', $pengajuan->nomor_surat) . '.pdf';
        return $pdf->stream($filename);
    }
}
