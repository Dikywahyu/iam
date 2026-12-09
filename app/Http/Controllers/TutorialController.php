<?php

namespace App\Http\Controllers;

use App\Services\Kepegawaian\AbsensiDashboardService;
use App\Services\Kepegawaian\CutiIzinService;
use Illuminate\Support\Facades\Auth;

class TutorialController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userRoles = $user->getRoleNames()->map(fn ($r) => trim((string) $r))->values();
        $userRolesLower = $userRoles->map(fn ($r) => strtolower($r))->all();

        $isSuperAdmin = in_array('super admin', $userRolesLower, true) || in_array('super-admin', $userRolesLower, true);
        $isKepegawaian = CutiIzinService::hasKepegawaianRole($user);
        $isUnitPj = !empty(CutiIzinService::getManagedUnitIds($user));
        $canRequestCuti = CutiIzinService::canUserRequestCuti($user);
        $canUseDashboardAbsensi = AbsensiDashboardService::canUseDashboardAbsensi($user);
        $hasKaryawan = (bool) $user->karyawan()->exists();

        $hasAnyRole = function (array $roles) use ($userRolesLower, $isSuperAdmin): bool {
            if ($isSuperAdmin) {
                return true;
            }
            $targets = array_map(fn ($r) => strtolower(trim($r)), $roles);
            return !empty(array_intersect($userRolesLower, $targets));
        };

        $hasPerm = function (string $permission) use ($user, $isSuperAdmin): bool {
            if ($isSuperAdmin) {
                return true;
            }
            try {
                return $user->can($permission);
            } catch (\Throwable $e) {
                return false;
            }
        };

        $allTutorials = [
            // =================================================================
            // 1. DASAR PENGGUNAAN (SEMUA ROLE)
            // =================================================================
            [
                'id'           => 'dasar-navigasi',
                'category'     => 'Dasar Akun & Navigasi',
                'icon'         => 'ti ti-compass',
                'color'        => 'primary',
                'title'        => 'Cara Mencari Menu & Melihat Halaman Utama',
                'audience'     => 'Semua Pengguna',
                'summary'      => 'Panduan cepat menemukan menu di sisi kiri layar dan memahami ringkasan di Dashboard.',
                'steps'        => [
                    'Lihat daftar menu di sebelah kiri layar. Menu sudah otomatis dikelompokkan dan membuka bagian halaman yang sedang Anda kunjungi.',
                    'Jika ingin mencari menu dengan cepat, klik kotak "Cari menu..." di bagian atas daftar menu kiri (atau tekan Ctrl + K pada keyboard), lalu ketik nama menu (misalnya: cuti, slip, program).',
                    'Klik logo lonceng di pojok kanan atas untuk melihat pemberitahuan terbaru (misalnya pengajuan cuti/izin atau disposisi pimpinan).',
                    'Untuk masuk ke aplikasi lain seperti SIAKAD, klik menu "Apps" di bagian atas layar atau tombol "BUKA Pintasan" pada halaman Dashboard.',
                ],
                'tip'          => 'Tekan tombol Esc pada keyboard untuk menghapus kata pencarian menu dan kembali ke tampilan semula.',
                'action_label' => 'Buka Dashboard',
                'action_url'   => route('dashboard'),
                'visible'      => true,
            ],
            [
                'id'           => 'dasar-keamanan-2fa',
                'category'     => 'Dasar Akun & Navigasi',
                'icon'         => 'ti ti-shield-lock',
                'color'        => 'success',
                'title'        => 'Mengamankan Akun dengan Verifikasi 2 Langkah (2FA) & Ubah Profil',
                'audience'     => 'Semua Pengguna',
                'summary'      => 'Melindungi akun agar tidak mudah disalahgunakan saat login di perangkat lain.',
                'steps'        => [
                    'Buka halaman Dashboard, lalu lihat kotak "2FA Auth" di bagian kanan atas.',
                    'Klik tombol status 2FA (jika masih bertuliskan OFF), lalu ikuti panduan pemindaian kode QR menggunakan aplikasi Google Authenticator di HP Anda.',
                    'Untuk mengubah foto, nama, atau kata sandi akun, klik foto profil Anda di pojok kanan atas layar lalu pilih pengaturan akun.',
                ],
                'tip'          => 'Simpan kode cadangan / aplikasi Authenticator Anda dengan aman agar proses login tetap lancar.',
                'action_label' => 'Cek Status 2FA di Dashboard',
                'action_url'   => route('dashboard'),
                'visible'      => true,
            ],

            // =================================================================
            // 2. CUTI, PERIZINAN & SLIP GAJI PEGAWAI
            // =================================================================
            [
                'id'           => 'pegawai-absensi-dashboard',
                'category'     => 'Cuti, Izin & Gaji Pegawai',
                'icon'         => 'ti ti-map-pin-check',
                'color'        => 'primary',
                'title'        => 'Cara Absen Masuk/Keluar & Cek Jam Kerja Minggu Ini di Dashboard',
                'audience'     => 'Tendik & Dosen',
                'summary'      => 'Panduan melakukan tap Absen Masuk dan Keluar langsung dari Dashboard menggunakan lokasi GPS area kampus.',
                'steps'        => [
                    'Buka halaman Dashboard dan pastikan izin lokasi (GPS) pada browser HP atau laptop Anda sudah diizinkan.',
                    'Sistem akan memeriksa jarak Anda otomatis. Tombol "Absen Masuk" atau "Absen Keluar" hanya aktif jika Anda berada dalam radius maksimal 150 meter dari area kampus CWCU.',
                    'Saat tiba di kampus, klik tombol "Absen Masuk" dan konfirmasi. Saat pulang, klik tombol "Absen Keluar".',
                    'Di sebelah kanan kotak absensi, Anda dapat langsung melihat "Total Jam Kerja Minggu Ini" beserta tombol "Rincian" untuk melihat jam masuk, keluar, dan durasi kerja tiap hari.',
                ],
                'tip'          => 'Jika status lokasi belum terbaca atau Anda baru tiba di kampus, tekan tombol "Perbarui GPS" untuk mendeteksi ulang jarak Anda.',
                'action_label' => 'Buka Absensi di Dashboard',
                'action_url'   => route('dashboard'),
                'visible'      => $canUseDashboardAbsensi || $isSuperAdmin,
            ],
            [
                'id'           => 'pegawai-campus-activity-feed',
                'category'     => 'Cuti, Izin & Gaji Pegawai',
                'icon'         => 'ti ti-message-circle',
                'color'        => 'info',
                'title'        => 'Cara Bagikan Aktivitas Harian di Campus Activity Feed',
                'audience'     => 'Dosen, Tendik & Seluruh Pegawai',
                'summary'      => 'Bagikan progres kerja harian seperti media sosial lengkap dengan foto, PDF, hashtag, dan @mention rekan kerja tanpa proses approval kaku.',
                'steps'        => [
                    'Buka menu Home → Campus Activity Feed di sidebar sebelah kiri.',
                    'Ketik cerita kegiatan Anda di kotak postingan atas. Tambahkan tagar seperti #Tridharma, #Pengajaran, #Penelitian, atau #PelayananAkademik.',
                    'Jika bekerja bersama rekan, ketik @ lalu pilih nama rekan kerja Anda. Rekan yang di-mention otomatis mendapat notifikasi di Dashboard dan lonceng atas.',
                    'Anda dapat melampirkan hingga 4 foto dan 1 file PDF, memilih visibilitas (Publik Kampus, Internal Unit, atau Khusus Pimpinan), lalu klik Posting.',
                    'Gunakan menu "Rekap & Export Pribadi" di panel kiri untuk mencetak laporan kegiatan Anda dalam format PDF atau Excel.',
                ],
                'tip'          => 'Rektor, Dekan, dan Kepegawaian juga dapat memantau grafik keaktifan dan rekap semua unit melalui menu Monitoring Aktivitas (Dashboard Eksekutif).',
                'action_label' => 'Buka Campus Activity Feed',
                'action_url'   => route('activity_feed.index'),
                'visible'      => true,
            ],
            [
                'id'           => 'pegawai-ajukan-cuti',
                'category'     => 'Cuti, Izin & Gaji Pegawai',
                'icon'         => 'ti ti-luggage',
                'color'        => 'info',
                'title'        => 'Cara Mengajukan Cuti & Memahami Kuota Cuti',
                'audience'     => 'Pegawai / Dosen Tetap / Struktural',
                'summary'      => 'Langkah mengajukan cuti tahunan maupun cuti tambahan (melahirkan, menikah, dll.) beserta batas kuotanya.',
                'steps'        => [
                    'Buka menu Kepegawaian → Pengajuan Cuti di sebelah kiri layar.',
                    'Di bagian atas halaman tersedia 4 kotak ringkasan sisa kuota Anda (Cuti Tahunan maksimal 12 hari dalam 1 tahun, dan maksimal 2 hari dalam 1 bulan).',
                    'Klik tombol "Ajukan Cuti", lalu pilih Jenis Cuti. Cuti seperti Cuti Hamil/Melahirkan, Menemani Istri Melahirkan, Menikah, Keluarga Meninggal, Sakit, dan Ibadah tidak memotong jatah Cuti Tahunan 12 hari.',
                    'Pilih Tanggal Mulai, Tanggal Selesai (Jumlah Hari akan terisi otomatis), isi Alasan Cuti, lalu klik "Kirim Pengajuan".',
                    'Selama status masih "Pending", Anda masih bisa mengubah atau membatalkan pengajuan lewat tombol di sebelah kanan tabel.',
                ],
                'tip'          => 'Setelah dikirim, atasan unit dan bagian Kepegawaian otomatis mendapat notifikasi. Anda juga bisa memantau sisa kuota langsung dari kartu berwarna di Dashboard.',
                'action_label' => 'Buka Menu Pengajuan Cuti',
                'action_url'   => route('kepegawaian.cuti.index'),
                'visible'      => $canRequestCuti && ($hasKaryawan || $hasPerm('cuti-list') || $isSuperAdmin),
            ],
            [
                'id'           => 'pegawai-ajukan-izin',
                'category'     => 'Cuti, Izin & Gaji Pegawai',
                'icon'         => 'ti ti-clock-edit',
                'color'        => 'warning',
                'title'        => 'Cara Mengajukan Izin (Terlambat, Pulang Cepat, Keluar Sementara)',
                'audience'     => 'Seluruh Karyawan & Dosen',
                'summary'      => 'Cara mengirim permohonan izin harian beserta lampiran bukti jika diperlukan.',
                'steps'        => [
                    'Buka menu Kepegawaian → Perizinan di sebelah kiri layar.',
                    'Klik tombol "Ajukan Izin", pilih Jenis Izin (Terlambat Masuk, Pulang Cepat, Keluar Kantor Sementara, atau Tidak Masuk).',
                    'Isi Tanggal Izin, Jam Mulai, Jam Selesai, dan Alasan Izin dengan jelas.',
                    'Jika ada surat tugas/dokter atau foto bukti, unggah pada kolom Bukti Lampiran (format JPG, PNG, atau PDF maksimal 2 MB), lalu klik "Kirim Pengajuan".',
                ],
                'tip'          => 'Jumlah izin yang Anda ambil dalam tahun berjalan otomatis tercatat di kartu "Sudah Izin" pada halaman Dashboard.',
                'action_label' => 'Buka Menu Perizinan',
                'action_url'   => route('kepegawaian.perizinan.index'),
                'visible'      => $hasKaryawan || $hasPerm('perizinan-list') || $isSuperAdmin,
            ],
            [
                'id'           => 'pegawai-slip-gaji',
                'category'     => 'Cuti, Izin & Gaji Pegawai',
                'icon'         => 'ti ti-receipt',
                'color'        => 'success',
                'title'        => 'Cara Melihat & Mengklaim Slip Gaji',
                'audience'     => 'Pegawai / Dosen Pemilik Akses Portal Slip',
                'summary'      => 'Membuka rincian gaji bulanan dan melengkapi data profil pegawai Anda.',
                'steps'        => [
                    'Buka menu Kepegawaian → Portal Slip Gaji di sebelah kiri layar.',
                    'Pilih periode gaji yang tersedia untuk melihat rincian penerimaan dan potongan Anda.',
                    'Pada halaman tersebut Anda juga dapat memperbarui data pendidikan, keluarga, atau riwayat jabatan fungsional jika diperlukan.',
                ],
                'tip'          => 'Pastikan data profil karyawan Anda sudah tertaut dengan akun login agar slip gaji tampil otomatis.',
                'action_label' => 'Buka Portal Slip Gaji',
                'action_url'   => route('portal.slip.index'),
                'visible'      => $hasPerm('portal-slip-list') || $hasKaryawan,
            ],

            // =================================================================
            // 3. PERSETUJUAN CUTI & IZIN (PENANGGUNG JAWAB UNIT & KEPEGAWAIAN)
            // =================================================================
            [
                'id'           => 'approval-cuti-izin',
                'category'     => 'Persetujuan Atasan & Kepegawaian',
                'icon'         => 'ti ti-checks',
                'color'        => 'warning',
                'title'        => 'Cara Menyetujui (ACC) atau Menolak Pengajuan Cuti & Izin Anggota',
                'audience'     => $isKepegawaian ? 'Role Kepegawaian (Semua Unit)' : 'Penanggung Jawab Unit Kerja',
                'summary'      => 'Panduan meninjau pengajuan cuti dan izin yang masuk serta alur bantuan ke Kepegawaian.',
                'steps'        => [
                    'Jika ada pengajuan baru, pemberitahuan akan muncul di ikon lonceng kanan atas DAN di kotak kuning "Perhatian Persetujuan" pada halaman Dashboard.',
                    'Klik tombol "ACC Cuti" / "ACC Izin" di Dashboard (atau buka menu Pengajuan Cuti / Perizinan lalu klik tab "Persetujuan Unit").',
                    'Klik tombol "Detail & Review" atau "Tinjau" pada baris pengajuan yang berstatus Pending untuk membaca alasan dan melihat lampiran.',
                    'Klik tombol hijau "ACC" untuk menyetujui atau tombol merah "Tolak" jika tidak disetujui. Pegawai pengaju otomatis menerima notifikasi hasilnya.',
                ],
                'tip'          => $isKepegawaian
                    ? 'Sebagai bagian Kepegawaian, Anda melihat pengajuan dari seluruh unit kerja agar bisa membantu ACC bila Penanggung Jawab unit sedang berhalangan.'
                    : 'Anda hanya melihat pengajuan anggota unit yang Anda pimpin. Jika Anda sedang berhalangan, silakan hubungi bagian Kepegawaian agar mereka membantu proses ACC.',
                'action_label' => 'Buka Persetujuan Cuti',
                'action_url'   => route('kepegawaian.cuti.index', ['tab' => 'approval']),
                'visible'      => $isUnitPj || $isKepegawaian || $isSuperAdmin,
            ],

            // =================================================================
            // 4. ADMINISTRASI KEPEGAWAIAN, SOTK & PENGGAJIAN
            // =================================================================
            [
                'id'           => 'hr-jenis-cuti',
                'category'     => 'Pengelolaan Kepegawaian & Unit',
                'icon'         => 'ti ti-adjustments-horizontal',
                'color'        => 'primary',
                'title'        => 'Cara Mengatur & Menambah Jenis Cuti dan Batas Kuotanya',
                'audience'     => 'Khusus Super Admin & Kepegawaian',
                'summary'      => 'Menambah kategori cuti baru serta mengatur batas maksimal hari per tahun, bulan, dan per pengajuan.',
                'steps'        => [
                    'Buka menu Kepegawaian → Master Jenis Cuti di sebelah kiri layar.',
                    'Klik "Tambah Jenis Cuti" untuk membuat kategori baru, atau klik ikon pensil (Edit) pada jenis cuti yang sudah ada.',
                    'Tentukan batas "Maks. per Tahun (Hari)", "Maks. per Bulan (Hari)", dan "Maks. per Pengajuan (Hari)". Kosongkan jika tidak ingin dibatasi angka tertentu.',
                    'Aktifkan sakelar "Memotong Kuota Cuti Tahunan" HANYA untuk cuti yang mengurangi jatah tahunan (12 hari/tahun). Untuk cuti hamil, menikah, atau duka cita, biarkan sakelar tersebut mati.',
                ],
                'tip'          => 'Gunakan tombol status Aktif/Nonaktif di tabel jika ingin menyembunyikan jenis cuti tertentu tanpa menghapus riwayat lama.',
                'action_label' => 'Buka Master Jenis Cuti',
                'action_url'   => route('kepegawaian.jenis_cuti.index'),
                'visible'      => $isKepegawaian || $isSuperAdmin,
            ],
            [
                'id'           => 'hr-unit-kerja-sotk',
                'category'     => 'Pengelolaan Kepegawaian & Unit',
                'icon'         => 'ti ti-building',
                'color'        => 'info',
                'title'        => 'Cara Mengisi Tata Kelola Unit Kerja (7 Poin) & Mencetak Dokumen SOTK',
                'audience'     => 'Kepegawaian / Admin Unit Kerja',
                'summary'      => 'Mengatur pimpinan unit, rincian fungsi beserta hubungan kerja antar unit, hingga mencetak dokumen SOTK.',
                'steps'        => [
                    'Buka menu Kepegawaian → Unit Kerja di sebelah kiri layar.',
                    'Klik "Tambah Unit Kerja" atau buka menu Aksi (titik tiga) → "Edit" pada unit yang diinginkan.',
                    'Pilih "Penanggung Jawab / Pimpinan Unit" (user terpilih akan menjadi pemberi ACC cuti/izin dan tampil sebagai pimpinan di dokumen SOTK).',
                    'Isi Deskripsi, Azas Peraturan (Pertor), Tugas, Hubungan Kerja Umum, serta tambahkan baris pada bagian Fungsi, Wewenang, dan Tanggung Jawab — pada tiap baris, pilih Unit Kerja/Satker yang berhubungan.',
                    'Untuk mencetak dokumen resmi, klik tombol hijau "Cetak" di kolom Profil atau menu Aksi → "Cetak SOTK & PK". Di halaman pratinjau cetak Anda bisa menyesuaikan nama institusi, tahun PK, atau logo lalu klik "Cetak / Simpan PDF".',
                ],
                'tip'          => 'Tabel 1.1 Perjanjian Kinerja dan Tabel 1.2 Penetapan Kinerja pada halaman cetak akan terisi otomatis jika unit tersebut sudah memiliki target program kerja rektor.',
                'action_label' => 'Buka Manajemen Unit Kerja',
                'action_url'   => route('kepegawaian.unit_kerja.index'),
                'visible'      => $hasPerm('unit-kerja-list') || $isKepegawaian,
            ],
            [
                'id'           => 'hr-data-karyawan-evaluasi',
                'category'     => 'Pengelolaan Kepegawaian & Unit',
                'icon'         => 'ti ti-users',
                'color'        => 'success',
                'title'        => 'Memantau Data Karyawan, Sisa Kuota Cuti & Grafik Evaluasi Cuti/Izin',
                'audience'     => 'Kepegawaian / Pimpinan / Admin SDM',
                'summary'      => 'Melihat rincian berapa kali tiap pegawai cuti/izin, sisa kuotanya, dan grafik tren bulanan.',
                'steps'        => [
                    'Buka menu Kepegawaian → Data Karyawan di sebelah kiri layar.',
                    'Pada bagian atas halaman terdapat grafik statistik pegawai serta 2 grafik khusus: "Evaluasi Tren Pengambilan Cuti & Izin" (Jan–Des) dan "Komposisi Jenis Cuti & Izin".',
                    'Gunakan tombol "Filter Data" jika ingin mengevaluasi unit kerja, status pegawai, atau tipe dosen/tendik tertentu — semua grafik akan mengikuti filter Anda.',
                    'Pada kolom "Cuti & Izin" di tabel daftar karyawan, langsung terlihat berapa kali pegawai cuti, sisa kuota tahunannya, dan berapa kali izin.',
                    'Untuk melihat riwayat lengkap per orang, klik menu Aksi → "Detail & Relasi" lalu buka tab "Riwayat Cuti & Izin".',
                ],
                'tip'          => 'Anda juga dapat mengklik ikon mata pada kolom Kehadiran untuk memeriksa rincian jam masuk/pulang pegawai.',
                'action_label' => 'Buka Data Karyawan',
                'action_url'   => route('kepegawaian.karyawan.index'),
                'visible'      => $hasPerm('karyawan-list') || $isKepegawaian,
            ],

            // =================================================================
            // 5. PROGRAM KERJA REKTOR, REALISASI, AMIA & OBE
            // =================================================================
            [
                'id'           => 'rektor-perencanaan',
                'category'     => 'Program Kerja Rektor & Mutu',
                'icon'         => 'ti ti-target-arrow',
                'color'        => 'primary',
                'title'        => 'Cara Menyusun Periode Renstra, Pilar IKU, Program Kerja & Target Unit',
                'audience'     => 'Pimpinan / Rektorat / Perencana',
                'summary'      => 'Alur berurutan dari menetapkan periode Renstra hingga membagikan target kinerja dan anggaran ke tiap unit.',
                'steps'        => [
                    'Mulai dari menu "Master Referensi" untuk memastikan pilihan status progres, satuan target, jenis bukti, dan status verifikasi LPM sudah tersedia.',
                    'Buka "Periode Renstra", tambah periode Renstra kampus lalu klik tombol aktifkan agar menjadi periode berjalan.',
                    'Buka "Pilar Strategis & IKU" untuk menyusun pohon strategi (Misi → Sasaran → Indikator Kinerja Utama/IKU).',
                    'Buka "Program Kerja Rektor", buat program kerja utama lalu klik menu Aksi → "Target Unit" untuk membagikan target per Triwulan (Q1–Q4), target tahunan, pagu RKAT, dan Rencana Aksi ke unit pelaksana.',
                ],
                'tip'          => 'Pastikan setiap Target Unit memilih Satuan dan Unit Pelaksana yang tepat agar langsung muncul di papan Kanban unit masing-masing.',
                'action_label' => 'Buka Program Kerja Rektor',
                'action_url'   => route('rektor.view.programs'),
                'visible'      => $hasPerm('rektor-program-list') || $hasPerm('rektor-pilar-list') || $hasPerm('rektor-renstra-list'),
            ],
            [
                'id'           => 'rektor-kanban-realisasi',
                'category'     => 'Program Kerja Rektor & Mutu',
                'icon'         => 'ti ti-layout-kanban',
                'color'        => 'info',
                'title'        => 'Cara Melaporkan Realisasi Program Kerja & Mengunggah Bukti (Kanban Unit)',
                'audience'     => 'Unit Pelaksana (Fakultas / Prodi / Biro / Lembaga)',
                'summary'      => 'Langkah unit kerja melaporkan capaian fisik, serapan anggaran, dan dokumen bukti akreditasi.',
                'steps'        => [
                    'Buka menu Program Kerja Rektor → Kanban Progres Unit di sebelah kiri layar.',
                    'Pilih unit kerja Anda (jika mengampu lebih dari satu unit) dan tahun anggaran, lalu klik kartu program kerja yang ingin dilaporkan.',
                    'Di jendela papan kerja, klik tombol "Tambah Realisasi & Bukti".',
                    'Isi Bulan, Triwulan, Capaian Fisik, Serapan Anggaran (Rp), Uraian Capaian, Kendala, serta Rencana Tindak Lanjut.',
                    'Klik "Tambah Baris Bukti" untuk mengunggah file dokumen (PDF/Gambar/Office) atau menempelkan tautan link, serta isi Tag Kriteria BAN-PT/LAM bila ada, lalu klik "Simpan Laporan Realisasi".',
                ],
                'tip'          => 'Kartu laporan Anda akan masuk ke kolom "Menunggu Verifikasi" untuk diperiksa oleh tim LPM.',
                'action_label' => 'Buka Kanban Progres Unit',
                'action_url'   => route('rektor.view.kanban'),
                'visible'      => $hasPerm('rektor-kanban-list') || $hasPerm('rektor-realisasi-list'),
            ],
            [
                'id'           => 'rektor-dashboard-disposisi',
                'category'     => 'Program Kerja Rektor & Mutu',
                'icon'         => 'ti ti-send',
                'color'        => 'danger',
                'title'        => 'Memantau Dashboard Rektorat & Mengirim / Menindaklanjuti Disposisi Pimpinan',
                'audience'     => 'Rektor / Pimpinan / Unit Penerima Arahan',
                'summary'      => 'Memantau persentase capaian unit kerja dan memberi atau menyelesaikan instruksi pimpinan.',
                'steps'        => [
                    'Buka "Dashboard Rektorat" untuk melihat ringkasan jumlah program aktif, total pagu RKAT, serapan anggaran, grafik status (Traffic Light), dan peringkat capaian unit.',
                    'Untuk memberi arahan pada program yang tertinggal, klik menu Aksi (titik tiga) di tabel Matriks Monitoring → pilih "Kirim Disposisi", tulis instruksi dan batas waktu.',
                    'Unit penerima membuka menu "Disposisi Pimpinan" untuk membaca arahan dan mengklik "Tindak Lanjut / Selesaikan" setelah arahan dikerjakan.',
                ],
                'tip'          => 'Gunakan filter Tahun Anggaran di pojok kanan atas Dashboard Rektorat untuk membandingkan capaian antar tahun.',
                'action_label' => 'Buka Dashboard Rektorat',
                'action_url'   => route('rektor.dashboard'),
                'visible'      => $hasPerm('rektor-dashboard-list') || $hasPerm('rektor-disposisi-list'),
            ],
            [
                'id'           => 'rektor-lpm-amia-obe',
                'category'     => 'Program Kerja Rektor & Mutu',
                'icon'         => 'ti ti-shield-check',
                'color'        => 'success',
                'title'        => 'Verifikasi Bukti LPM, Audit Mutu (AMIA) & Ketercapaian OBE/CPL',
                'audience'     => 'Tim LPM / Auditor Mutu / Kaprodi OBE',
                'summary'      => 'Memverifikasi realisasi program di Kanban, mencatat temuan audit PTK, dan merekap skor CPL.',
                'steps'        => [
                    'Verifikasi LPM: Di menu "Kanban Progres Unit", tim LPM dapat langsung menggeser kartu realisasi ke kolom status verifikasi (atau memverifikasi lewat menu "Realisasi & Bukti").',
                    'Audit Mutu (AMIA): Buka menu "Audit Mutu (AMIA)" → buat Periode Audit & RTM, tentukan Penugasan Auditor, catat Temuan Audit (PLOR), tunggu tanggapan Akar Masalah & PTK dari unit teraudit, lalu tutup temuan setelah diverifikasi.',
                    'OBE & CPL: Buka menu "Ketercapaian OBE & CPL" untuk mendaftarkan rumusan CPL Prodi dan mencatat nilai rata-rata capaian per semester beserta rencana perbaikan (CQI).',
                ],
                'tip'          => 'Setiap temuan AMIA dan CPL Prodi dapat ditautkan ke Pilar/IKU Renstra agar terhubung dengan evaluasi kinerja kampus.',
                'action_label' => 'Buka Audit Mutu (AMIA)',
                'action_url'   => route('rektor.view.amia'),
                'visible'      => $hasAnyRole(['LPM']) || $hasPerm('rektor-amia-list') || $hasPerm('rektor-obe-list') || $hasPerm('rektor-realisasi-verify'),
            ],

            // =================================================================
            // 6. KEGIATAN, PRESENSI QR & ADMINISTRATOR
            // =================================================================
            [
                'id'           => 'apps-kegiatan-qr',
                'category'     => 'Kegiatan & Utilitas Kampus',
                'icon'         => 'ti ti-qrcode',
                'color'        => 'info',
                'title'        => 'Cara Membuat Kegiatan, Layar QR Presensi & Berita Acara',
                'audience'     => 'Panitia / Operator Kegiatan / Prodi',
                'summary'      => 'Menyelenggarakan daftar hadir digital lewat scan QR Code dan mencetak berita acara bertanda tangan digital.',
                'steps'        => [
                    'Buka menu Presensi & Kegiatan → Kegiatan & Sesi di sebelah kiri layar.',
                    'Buat data kegiatan baru, lalu tambahkan Sesi Pertemuan untuk mendapatkan link/tampilan Layar QR Code yang bisa ditampilkan ke peserta.',
                    'Peserta cukup memindai QR Code lewat kamera HP untuk mengisi daftar hadir tanpa harus login.',
                    'Rekap kehadiran dapat diunduh dalam format Excel/PDF, dan notulensi/Berita Acara dapat dicetak beserta QR tanda tangan digital.',
                ],
                'tip'          => 'Gunakan juga menu "Apps" di atas layar untuk membuka Catatan Kanban, Short Links pemendek URL, dan Validasi Berkas PDF berstempel QR.',
                'action_label' => 'Buka Kegiatan & Sesi',
                'action_url'   => route('apps.activities.index'),
                'visible'      => $hasPerm('activity-list') || $hasPerm('activity-type-list'),
            ],
            [
                'id'           => 'admin-manajemen-sistem',
                'category'     => 'Administrator Sistem',
                'icon'         => 'ti ti-settings',
                'color'        => 'dark',
                'title'        => 'Pengelolaan User, Role/Hak Akses, Client SSO & Cache Sistem',
                'audience'     => 'Khusus Super Admin / Administrator IT',
                'summary'      => 'Mengatur akun pengguna, hak akses menu, integrasi aplikasi eksternal (SIAKAD), dan penyegaran cache.',
                'steps'        => [
                    'Buka Administrator → Manajemen User untuk melihat daftar pengguna, mereset password di brankas kredensial, serta menetapkan Role pengguna.',
                    'Gunakan menu "User Roles" dan "Permissions" untuk mengatur hak akses tiap jabatan di kampus.',
                    'Buka menu "API Client" untuk mengelola Client ID dan Secret bagi aplikasi yang login melalui SSO IAM.',
                    'Jika melakukan perubahan konfigurasi atau hak akses, klik menu "Clear Cache" di bagian bawah sidebar untuk menyegarkan sistem.',
                ],
                'tip'          => 'Setelah mengubah role user, minta user terkait logout/login ulang atau tekan tombol Refresh Hak Akses di SIAKAD agar role terbaru terbaca.',
                'action_label' => 'Buka Manajemen User',
                'action_url'   => route('admin.users.data'),
                'visible'      => $hasPerm('user-list') || $hasPerm('role-list') || $hasPerm('api-list'),
            ],
        ];

        $tutorials = collect($allTutorials)
            ->filter(fn ($item) => !empty($item['visible']))
            ->values();

        $categories = $tutorials->pluck('category')->unique()->values();

        return view('tutorial.index', [
            'tutorials'      => $tutorials,
            'categories'     => $categories,
            'userRoles'      => $userRoles,
            'isUnitPj'       => $isUnitPj,
            'isSuperAdmin'   => $isSuperAdmin,
        ]);
    }
}
