# SSOIAM — Portal IAM, Kepegawaian & Program Kerja Rektor (CWCU)

Aplikasi portal terpadu berbasis **Laravel 12** (PHP `^8.2`) yang berfungsi sebagai pusat **Identity & Access Management (IAM / SSO)** kampus sekaligus sistem operasional **Program Kerja Rektor (SPMI, AMIA, OBE)**, **Kepegawaian & Penggajian**, serta **Utilitas Digital Kampus** (Presensi QR, Berita Acara Digital, Validasi Dokumen QR, Short Link, dan Kanban).

---

## Daftar Isi

1. [Ringkasan Teknologi & Arsitektur](#1-ringkasan-teknologi--arsitektur)
2. [Daftar Modul Aplikasi](#2-daftar-modul-aplikasi)
3. [Tutorial Modul Program Kerja Rektor](#3-tutorial-modul-program-kerja-rektor)
4. [Panduan Cepat Fungsi Lainnya](#4-panduan-cepat-fungsi-lainnya)
5. [Perintah Artisan & Maintenance](#5-perintah-artisan--maintenance)
6. [Arsitektur Ekosistem & ERD](#6-arsitektur-ekosistem--erd)

---

## 1. Ringkasan Teknologi & Arsitektur

- **Framework**: Laravel `^12.0` (PHP `^8.2`)
- **Database**: MySQL / MariaDB (mendukung migrasi modular di `database/migrations/{kanban,apps,Kepegawaian,activity,Rektor}`)
- **Autentikasi & SSO**: Laravel Passport (OAuth2), Laravel Sanctum, Laravel Socialite (Google Login), Google 2FA (`pragmarx/google2fa-laravel`)
- **Otorisasi & Audit**: Spatie Laravel Permission (`web` & `api` guard), Spatie Activitylog, serta `SystemActivityLog` untuk modul Rektorat
- **Utilitas Dokumen & Keamanan ID**: `setasign/fpdi` & `setasign/fpdf` (stempel QR PDF), `chillerlan/php-qrcode` / `bacon/bacon-qr-code`, `vinkla/hashids`
- **Frontend**: Blade + Bootstrap + DataTables + Select2 + ApexCharts + SortableJS (aset statis di `public/dist/`)

---

## 2. Daftar Modul Aplikasi

| Domain | Fitur Utama | Akses URL Utama |
|---|---|---|
| **IAM & SSO** | Login, Google OAuth, 2FA, Manajemen User, Role, Permission, OAuth2 API Client, Sinkronisasi Role SIAKAD | `/auth/login`, `/admin/users/data`, `/admin/roles`, `/admin/permissions`, `/admin/api-clients` |
| **Program Kerja Rektor** | Dashboard Eksekutif, Kanban Progres Unit, Program Kerja & Target Unit, Rencana Aksi, Realisasi & Bukti Akreditasi, Disposisi Pimpinan, Renstra, Pilar/IKU, Master Referensi, AMIA, OBE/CPL | `/rektor/dashboard`, `/rektor/monitoring/kanban-unit`, `/rektor/program-kerja`, `/rektor/amia/audit-mutu`, `/rektor/obe/ketercapaian-cpl` |
| **Kepegawaian (HRIS)** | Data Karyawan, Unit Kerja & Penanggung Jawab, Jabatan Fungsional, Absensi, Cuti, Perizinan, Penggajian & Portal Slip Gaji | `/kepegawaian/karyawan`, `/kepegawaian/unit-kerja`, `/kepegawaian/absensi`, `/kepegawaian/rekap-gaji`, `/portal-gaji` |
| **Apps & Utilitas** | Kegiatan & Sesi Presensi QR, Berita Acara Digital, Validasi & Stempel QR PDF, Short Link, Kanban Board Umum, Campus Activity Feed (Laporan Kinerja Harian Sosial Media), Panduan Penggunaan (Tutorial per Role) | `/apps/activities`, `/apps/activity-reports`, `/document-validations`, `/short-links`, `/kanban`, `/campus-feed`, `/tutorial` |

---

## 3. Tutorial Modul Program Kerja Rektor

Modul Program Kerja Rektor dirancang mengikuti siklus manajemen strategis dan penjaminan mutu perguruan tinggi (**Renstra → Pilar/IKU → Program & Cascading Target → Rencana Aksi → Realisasi & Bukti → Verifikasi LPM → Disposisi → AMIA & OBE**).

### Langkah 0 — Pengaturan Permission & Penanggung Jawab Unit

1. **Permission Menu Sidebar** (didefinisikan di `app/Providers/AppServiceProvider.php`):
   Pastikan role terkait (misal `Super Admin`, `Rektor`, `LPM`, `Dekan`, `Kaprodi`) memiliki permission sesuai kebutuhan:
   - `rektor-dashboard-list` — Dashboard Rektorat
   - `rektor-kanban-list` — Kanban Progres Unit
   - `rektor-program-list` — Daftar Program Kerja & Target Unit
   - `rektor-realisasi-list` — Pelaporan Realisasi & Bukti
   - `rektor-realisasi-verify` — Hak Verifikasi & Drag-and-Drop status realisasi oleh LPM
   - `rektor-disposisi-list` — Disposisi Pimpinan
   - `rektor-pilar-list` — Pilar Strategis & IKU
   - `rektor-renstra-list` — Periode Renstra
   - `rektor-referensi-list` — Master Referensi
   - `rektor-amia-list` — Audit Mutu (AMIA)
   - `rektor-obe-list` — Ketercapaian OBE & CPL

2. **Delegasi Unit Kerja ke User**:
   - Buka menu **Kepegawaian → Unit Kerja** (`/kepegawaian/unit-kerja`).
   - Atur **Penanggung Jawab** (user pimpinan/PIC unit) pada masing-masing Fakultas, Prodi, atau Biro.
   - User yang terhubung ke unit kerja tertentu akan melihat program kerja unitnya di halaman **Kanban Progres Unit**. (Jika user tidak diikat ke unit mana pun—misal Rektor/Super Admin—maka semua unit akan tampil).

---

### Langkah 1 — Isi Master Referensi Dinamis
**Menu:** `Program Kerja Rektor → Master Referensi` (`/rektor/master/referensi`)

Isi opsi dropdown dan status warna untuk 9 kategori referensi sebelum membuat program kerja:
1. **Status Progres (Traffic Light)** (`progress_status`) — misal: *Sesuai Target (Hijau)*, *Perlu Perhatian (Kuning)*, *Terlambat (Merah)*.
2. **Satuan Pengukuran Target** (`measurement_unit`) — misal: *Dokumen*, *Persen (%)*, *Kegiatan*, *Publikasi*.
3. **Kategori Indikator (IKU / IKT)** (`iku_type`) — misal: *IKU*, *IKT*.
4. **Jenis Dokumen Bukti** (`evidence_type`) — misal: *SK Rektor*, *Laporan Kegiatan*, *Sertifikat*, *Tautan Publikasi*.
5. **Prioritas Program Kerja** (`program_priority`) — misal: *Utama / Strategis*, *Pendukung*.
6. **Status Verifikasi LPM** (`verification_status`) — digunakan sebagai **kolom pada Kanban Verifikasi**, misal: *Revisi / Belum Lengkap*, *Terverifikasi LPM*, *Valid untuk Akreditasi*.
7. **Kategori Temuan AMIA** (`amia_finding_category`) — misal: *KS (Kesesuaian)*, *OB (Observasi)*, *KTS (Ketidaksesuaian)*.
8. **Status PTK AMIA** (`amia_ptk_status`) — misal: *Open*, *Proses Perbaikan*, *Closed*.
9. **Domain CPL OBE** (`obe_domain`) — misal: *Sikap*, *Pengetahuan*, *Keterampilan Umum*, *Keterampilan Khusus*.

---

### Langkah 2 — Buat & Aktifkan Periode Renstra
**Menu:** `Program Kerja Rektor → Periode Renstra` (`/rektor/master/periode-renstra`)

1. Klik tambah periode (contoh: Kode `RENSTRA-2025`, Nama `Renstra CWCU 2025–2029`, Tahun Awal `2025`, Tahun Akhir `2029`).
2. Aktifkan periode yang sedang berjalan (hanya satu periode yang aktif pada satu waktu).

---

### Langkah 3 — Susun Pilar Strategis & IKU
**Menu:** `Program Kerja Rektor → Pilar Strategis & IKU` (`/rektor/master/pilar-iku`)

1. Pilih **Periode Renstra**.
2. Buat hierarki secara berjenjang menggunakan kolom **Induk Pilar / Sasaran (Parent)**:
   - Level 1 (Root): **Misi / Pilar Strategis**
   - Level 2: **Sasaran Strategis** (pilih Level 1 sebagai parent)
   - Level 3: **Indikator Kinerja (IKU / IKT)** (pilih Level 2 sebagai parent dan pilih Kategori IKU)

---

### Langkah 4 — Buat Program Kerja & Cascading Target Unit
**Menu:** `Program Kerja Rektor → Program Kerja Rektor` (`/rektor/program-kerja`)

1. Klik **Tambah Program Kerja**, pilih **Periode Renstra**, **Pilar / IKU Terkait**, isi **Kode Program**, **Judul**, **Koordinator Utama (Lead Unit)**, dan **Prioritas**.
2. Pada kolom aksi di tabel Program Kerja, buka halaman **Target Unit** (`/rektor/program-kerja/{hashid}/target-unit`):
   - Klik **Tetapkan Target Unit** untuk menurunkan program ke unit pelaksana (Fakultas/Prodi/Biro).
   - Isi **Tahun Anggaran**, **Satuan Target**, **Breakdown Triwulan (Q1–Q4)**, **Total Target Tahunan**, **Pagu Anggaran RKAT (Rp)**, dan **Status Traffic Light**.
   - Pada menu aksi setiap target unit, klik **Rencana Aksi** untuk merinci sub-kegiatan operasional, tanggal pelaksanaan, dan kebutuhan anggaran unit.

---

### Langkah 5 — Pelaporan Realisasi Unit & Verifikasi Kanban LPM
**Menu:** `Program Kerja Rektor → Kanban Progres Unit` (`/rektor/monitoring/kanban-unit`) atau `Realisasi & Bukti` (`/rektor/monitoring/realisasi`)

**Alur Unit Pelaksana (Pelaporan):**
1. Buka **Kanban Progres Unit** dan klik kartu program kerja yang didelegasikan ke unit Anda.
2. Di dalam modal kerja, klik **Tambah Realisasi & Bukti**.
3. Isi **Bulan**, **Triwulan**, **Capaian Fisik**, **Serapan Anggaran (Rp)**, **Uraian Capaian**, **Kendala**, dan **Rencana Tindak Lanjut**.
4. Klik **Tambah Baris Bukti** untuk mengunggah dokumen (PDF/gambar/Office maks 10 MB) atau menempelkan **URL Link**, lalu isi **Tag Kriteria BAN-PT/LAM** (contoh: `Kriteria 9 - Luaran`) agar mudah ditelusuri saat akreditasi.

**Alur Tim LPM (Verifikasi):**
- User dengan role `LPM`, `Super Admin`, atau permission `rektor-realisasi-verify` dapat:
  - Menggeser (*drag-and-drop*) kartu realisasi antar kolom status verifikasi di **Kanban Progres Unit**, atau
  - Memverifikasi melalui menu aksi **Verifikasi LPM** di halaman **Realisasi & Bukti**.

**Fitur Simulasi Pejabat Unit (Impersonate):**
- Khusus `Super Admin` dan `Rektor`, di pojok kanan atas halaman **Kanban Progres Unit** tersedia dropdown **Bertindak Sebagai User** untuk melihat tampilan papan kerja dari sudut pandang pejabat/PIC unit tertentu. Klik **Kembali ke Akun Asli** pada banner merah untuk keluar dari mode simulasi. Seluruh perpindahan akun otomatis tercatat di tabel `system_activity_logs`.

---

### Langkah 6 — Monitoring Eksekutif & Disposisi Pimpinan
**Menu:** `Dashboard Rektorat` (`/rektor/dashboard`) & `Disposisi Pimpinan` (`/rektor/monitoring/disposisi`)

1. Di **Dashboard Rektorat**, pilih **Tahun Anggaran** dan **Unit Kerja** untuk memantau:
   - KPI Ringkas (*Program Kerja Aktif*, *Total Pagu RKAT*, *Serapan Anggaran*, *Disposisi Pending*).
   - Grafik Donat **Status Capaian (Traffic Light)** dan **Leaderboard Capaian Unit Kerja (%)**.
   - Tabel **Matriks Monitoring Target Unit Kerja**.
2. Jika ada unit yang capaiannya tertinggal, klik menu aksi pada baris tersebut → **Kirim Disposisi** untuk memberikan instruksi pimpinan dan batas waktu (*deadline*).
3. Unit tujuan membuka **Disposisi Pimpinan** (`/rektor/monitoring/disposisi`) untuk membaca arahan dan mengirim catatan penyelesaian (**Tindak Lanjut / Resolve**).

---

### Langkah 7 — Siklus Audit Mutu Internal Akademik (AMIA)
**Menu:** `Program Kerja Rektor → Audit Mutu (AMIA)` (`/rektor/amia/audit-mutu`)

Terdapat 3 tab sesuai alur audit:
1. **Tab Periode Audit & RTM**: Buat periode audit AMIA (terhubung ke Renstra), catat tanggal pelaksanaan audit serta tanggal dan ringkasan **RTM (Rapat Tinjauan Manajemen)**.
2. **Tab Penugasan Auditor**: Plotting tim auditor (Ketua/Anggota Auditor), nomor SK tugas, tanggal visitasi, dan unit kerja teraudit (*auditee*).
3. **Tab Kertas Kerja Temuan & PTK**:
   - **Auditor** mencatat temuan berbasis **PLOR**, kategori temuan (`KS`/`OB`/`KTS`), batas waktu perbaikan, serta menautkannya ke Pilar/IKU atau Target Unit terkait.
   - **Auditee** mengisi tanggapan **PTK** (*Analisis Akar Masalah*, *Rencana Tindakan Koreksi*, dan *Tindakan Pencegahan*).
   - **Auditor** memverifikasi perbaikan dan menutup temuan (*Close Finding*).

---

### Langkah 8 — Ketercapaian OBE & CPL Program Studi
**Menu:** `Program Kerja Rektor → Ketercapaian OBE & CPL` (`/rektor/obe/ketercapaian-cpl`)

1. Klik **Tambah Rumusan CPL** untuk mendaftarkan CPL tiap Program Studi, versi kurikulum, domain CPL, ambang batas kelulusan (*target passing score*), dan menautkannya ke Pilar/IKU.
2. Pada aksi baris CPL, input **Pengukuran & Evaluasi CQI**: tahun akademik, semester, angkatan (*cohort*), skor ketercapaian rata-rata, persentase mahasiswa lulus, analisis evaluasi, rencana perbaikan berkelanjutan (**CQI**), serta unggah file portofolio bukti.

---

## 4. Panduan Cepat Fungsi Lainnya

### A. SSO (OAuth2 Passport) & Integrasi SIAKAD
- **Kelola Client SSO**: Masuk ke `/admin/api-clients` untuk membuat `client_id`, `client_secret`, dan `redirect_uri` aplikasi klien (misal SIAKAD).
- **Endpoint Profil User** (dilindungi `auth:api` Bearer Token):
  - `GET /api/user-profile` dan `GET /api/user` mengembalikan data user beserta daftar `roles` dan `permissions` Spatie.
- **Sinkronisasi Role**:
  - `POST /api/update-claimed-role` (via Passport token) atau `POST /api/v1/sync-role-siakad` (antar-server).
- **Keamanan Akun**: Pengguna dapat mengaktifkan Google Authenticator **2FA** melalui `/auth/2fa/setup` atau login dengan **Google Socialite** (`/auth/google`).

### B. Kepegawaian (HRIS), SOTK Unit Kerja, Cuti/Izin & Penggajian
- **Unit Kerja & Cetak SOTK (`/kepegawaian/unit-kerja`)**:
  - Master struktur unit kerja dilengkapi relasi Penanggung Jawab, daftar anggota unit, serta **7 aspek Tata Kelola / OTK**: *Deskripsi*, *Azas Peraturan (Pertor)*, *Tugas*, *Fungsi*, *Wewenang*, *Tanggung Jawab*, dan *Hubungan Kerja*.
  - Setiap butir **Fungsi**, **Wewenang**, dan **Tanggung Jawab** (`unit_kerja_items`) dapat dihubungkan langsung ke satu atau beberapa unit/satuan kerja internal (`unit_kerja_item_relasi`) maupun pihak eksternal (*YLPT-UI*, *Senat*, *LLDIKTI*, *Semua Satker*).
  - Dilengkapi fitur **Cetak SOTK** (`/kepegawaian/unit-kerja/{id}/cetak-sotk`) berformat A4 siap cetak/PDF yang memuat dokumen SOTK lengkap serta **Tabel 1.1 Perjanjian Kinerja** dan **Tabel 1.2 Penetapan Kinerja** (terhubung ke target kinerja unit pada modul Program Kerja Rektor).
- **Data Karyawan & Evaluasi (`/kepegawaian/karyawan`)**:
  - CRUD pegawai, sinkronisasi API kepegawaian, ekspor Excel, rekap jam kerja & kehadiran, serta manajemen relasi (*Pendidikan*, *Keluarga*, *Jabatan Fungsional*).
  - Menampilkan ringkasan **Cuti & Izin** tiap karyawan pada tabel utama (*jumlah kali/hari cuti*, *sisa kuota cuti tahunan*, *cuti tambahan*, dan *jumlah izin*) serta tab **Riwayat Cuti & Izin** pada modal *Detail & Manajemen Relasi*.
  - Dilengkapi **2 Grafik Evaluasi Cuti & Izin** (mengikuti filter aktif): *Tren Bulanan Pengambilan Cuti & Izin* (Jan–Des) dan *Komposisi Jenis Cuti & Izin*.
- **Master Jenis Cuti (`/kepegawaian/jenis-cuti`)**:
  - Menu khusus **`Super Admin`** dan **`Kepegawaian`** untuk menambah, mengubah, mengaktifkan/menonaktifkan, dan menghapus jenis cuti (`jenis_cutis`), termasuk pengaturan apakah memotong kuota tahunan, batas hari per tahun, batas hari per bulan, dan batas hari per pengajuan (otomatis terisi nilai awal dari `config/kepegawaian.php` jika tabel masih kosong).
- **Cuti & Perizinan (`/kepegawaian/cuti` & `/kepegawaian/perizinan`)**:
  - **Otorisasi Persetujuan Ketat**: Tab *Persetujuan Unit* hanya dapat diakses dan diproses (ACC/Tolak) oleh **Penanggung Jawab Unit Kerja** (khusus anggota unitnya) dan user ber-role **`Kepegawaian`** (seluruh unit kerja sebagai eskalasi bila PJ berhalangan).
  - **Notifikasi Ganda & Notice Dashboard**: Setiap pengajuan, pembaruan, pembatalan, maupun hasil ACC/Tolak mengirimkan notifikasi ke **Penanggung Jawab Unit** dan **`Kepegawaian`** di kolom notifikasi (`?tab=approval`). Dashboard menampilkan **Notice Persetujuan Pending** bagi PJ/Kepegawaian serta **4 kartu ringkasan berwarna modern** (*Cuti Diambil*, *Sisa Kuota Cuti*, *Kuota Bulan Ini*, dan *Sudah Izin*) untuk pegawai.
  - **Aturan Role & Kuota Cuti** (konfigurasi di `config/kepegawaian.php`, tabel `jenis_cutis`, dan `App\Services\Kepegawaian\CutiIzinService`):
    - Hanya role pegawai yang terdaftar di `cuti.allowed_roles` yang dapat mengajukan cuti.
    - **Cuti Tahunan**: default kuota **12 hari/tahun** dengan batas maksimal **2 hari/bulan** (dapat disesuaikan oleh `Super Admin` / `Kepegawaian` di menu Master Jenis Cuti).
    - **Cuti Tambahan di Luar Kuota Tahunan**: *Cuti Hamil / Melahirkan* (maks. 90 hari), *Cuti Menemani Istri Hamil / Melahirkan* (maks. 3 hari), *Cuti Menikah* (maks. 3 hari), *Cuti Menikahkan / Khitanan / Baptis Anak* (maks. 2 hari), *Cuti Keluarga Meninggal Dunia* (maks. 3 hari), *Cuti Sakit*, *Cuti Ibadah*, dan *Cuti Alasan Penting*.
- **Absensi & Penggajian**: Monitoring absensi (`/kepegawaian/absensi`) dengan pelacakan checkpoint ID endpoint API pada tabel `absensi_sync_states` (agar `last_id` selalu merujuk ke ID asli dari API, bukan ID auto-increment lokal `absensis.id`), **Absensi Masuk/Keluar berbasis GPS Dashboard** khusus role **`Tendik`** & **`Dosen`** (dibatasi geofence Haversine maksimal **150 meter** dari titik kampus Universitas Cipta Wacana `-8.0228469, 112.6244538` di `config/kepegawaian.php`) lengkap dengan widget **Total Jam Kerja Minggu Ini** & rincian harian pada `/dashboard`, komponen gaji (`/kepegawaian/komponen-gaji`), periode gaji (`/kepegawaian/periode-gaji`), input/import gaji periode (`/kepegawaian/gaji-karyawan-periode`), generate rekap & cetak slip (`/kepegawaian/rekap-gaji`) beserta **notifikasi WhatsApp Bulk (baris terpilih) & Manual** via `WhatsAppService` (`WA_API_URL` / `WA_API_KEY` ke `http://119.82.242.147:3001/api/v1/messages/*`), serta klaim/lihat slip oleh pegawai di `/portal-gaji`.

### C. Kegiatan, Presensi QR & Berita Acara Digital
- **Kegiatan & Sesi (`/apps/activities`)**: Buat agenda kegiatan dan sesi pertemuan. Setiap sesi menghasilkan layar QR Code (`/apps/sessions/{session}/qr-display`).
- **Presensi Publik (`/presensi/{token}`)**: Peserta internal maupun tamu eksternal cukup memindai QR tanpa harus login. Rekap dapat diekspor ke Excel/PDF di `/apps/attendances`.
- **Berita Acara & Tanda Tangan Digital (`/apps/activity-reports`)**: Buat notulensi, cetak PDF, sahkan secara digital, dan verifikasi keaslian QR tanda tangan secara publik di `/verify-report/{token}`.

### D. Validasi Dokumen QR, Short Link & Kanban Umum
- **Validasi Dokumen PDF (`/document-validations`)**: Unggah PDF, posisikan stempel QR secara interaktif (*drag-and-drop*), dan bagikan link verifikasi publik (`/verify/{short_code}`).
- **Short Link & QR Generator (`/short-links`)**: Buat tautan pendek `domain.ac.id/s/{kode}` beserta QR Code instan.
- **Kanban Kolaboratif (`/kanban`)**: Board tugas bebas dengan fitur *share board* dan manajemen anggota tim.

### E. Navigasi Sidebar (Left Menu)
- **Pencarian Menu Cepat**: Kotak pencarian pada *left sidebar* (`aside.blade.php`) mendukung pencarian real-time berdasarkan nama menu maupun kategori, dilengkapi shortcut keyboard **`Ctrl + K`** / **`/`** dan **`Esc`** untuk reset.
- **Tampilan Fokus Halaman Aktif**: Kategori menu yang memuat halaman sedang dibuka otomatis terbuka, disorot, dan digulir agar langsung terlihat; kategori lain diringkas rapi dan dapat dibuka/tutup dengan klik.

### F. Panduan Penggunaan / Menu Tutorial Sesuai Role (`/tutorial`)
- **Bahasa Sederhana untuk Pengguna Awam**: Menyajikan panduan langkah demi langkah bernomor, tips praktis, serta tombol pintas **"Buka Menu Ini"** (`TutorialController` + `resources/views/tutorial/index.blade.php`) pada kategori menu **Home → Panduan Penggunaan**.
- **Visibilitas Ketat Berdasarkan Role & Status**: Kartu panduan otomatis disaring sesuai peran (*role*), hak akses (*permission*), status pegawai, dan status **Penanggung Jawab Unit Kerja** pengguna yang sedang login (`Super Admin` melihat seluruh panduan; pegawai melihat panduan cuti/izin/slip gaji; Penanggung Jawab Unit & `Kepegawaian` melihat panduan persetujuan; pimpinan/auditor/kaprodi melihat panduan Program Kerja, AMIA, dan OBE sesuai aksesnya).
- **Pencarian & Filter Kategori Instan**: Dilengkapi kotak pencarian kata kunci real-time dan tombol filter kategori agar pengguna langsung menemukan panduan yang dibutuhkan.

### G. Campus Activity Feed — Laporan Kinerja & Aktivitas Harian (`/campus-feed`)
- **Antarmuka 3 Kolom ala Media Sosial**: Kolom kiri (profil, statistik bulanan, streak aktif, navigasi, & export pribadi), kolom tengah (Quick Activity Composer + Timeline Feed), kolom kanan (filter cepat Role/Unit, topik `#hashtag` populer, & leaderboard pegawai paling aktif).
- **Composer Kaya Fitur**: Mendukung tagar otomatis (`#Tridharma`, `#Pengajaran`, `#Penelitian`, `#PelayananAkademik`, `#Administrasi`, `#Rapat`), upload maksimal **4 foto** (grid otomatis) & **1 PDF**, pilihan visibilitas (`public`, `unit`, `leadership`), serta **`@mention` autocomplete**.
- **Notifikasi Mention Terintegrasi**: User yang di-mention otomatis tercatat sebagai kolaborator, menerima notifikasi `ActivityMentionNotification` pada panel lonceng header, serta muncul di notice **Anda Di-Mention di Campus Activity Feed** pada halaman `/dashboard`.
- **Interaksi Sosial & Export**: 5 reaksi positif (`👏 Apresiasi`, `🔥 Produktif`, `💡 Inspiratif`, `👍 Suka`, `❤️ Love`), komentar inline, serta export rekap pribadi & eksekutif ke PDF (cetak A4) dan Excel (`.xls`).
- **Dashboard Eksekutif (`/campus-feed/executive`)**: Khusus `Rektor`, `Kepegawaian`, `Super Admin`, dan `Dekan`/Kepala Unit dengan grafik ApexCharts harian & per unit, filter lanjutan, serta export keseluruhan.
- **Seeder Demo**: Tersedia `php artisan db:seed --class=CampusActivitySeeder` untuk mengisi akun demo (Rektor, Dekan FT, Kepegawaian, 3 Dosen, 3 Tendik) beserta contoh postingan, foto placeholder, mention, reaksi, dan komentar.

---

## 5. Perintah Artisan & Maintenance

Folder migrasi tambahan (`kanban`, `apps`, `Kepegawaian`, `activity`, `Rektor`) sudah otomatis didaftarkan di `AppServiceProvider`.

### Setup Awal di Server Baru / Hosting
```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan passport:keys
php artisan storage:link
```
> **Penting:** Jika hosting tidak mendukung `php artisan storage:link` (symlink dinonaktifkan), aplikasi sudah menyediakan route fallback `GET /storage/{path}` di `routes/web.php` sehingga file di `storage/app/public/` (foto Activity Feed, lampiran PDF, bukti realisasi, dll.) tetap otomatis dapat diakses via `/storage/...`.

### Perintah Artisan Kustom & Scheduler
- Sinkronisasi absensi manual (menggunakan `last_api_id` dari tabel `absensi_sync_states`):
  ```bash
  php artisan absensi:sync
  # Opsi lanjutan:
  php artisan absensi:sync --all
  php artisan absensi:sync --last-id=15000 --all
  ```
  *(Sudah dijadwalkan berjalan setiap jam di `routes/console.php`; pastikan cron server menjalankan `* * * * * php artisan schedule:run >> /dev/null 2>&1` jika fitur ini dipakai).*
- Bersihkan user tanpa role:
  ```bash
  php artisan users:clean-norole
  ```

---

## 6. Arsitektur Ekosistem & ERD

### A. Peta Integrasi Ekosistem SSOIAM

```mermaid
flowchart LR
    U["Dosen, Tendik & Pimpinan"] -->|Browser / Mobile| IAM["SSOIAM Portal (Laravel 12)"]
    IAM -->|OAuth2 / Passport SSO| SIAKAD["SIAKAD & Aplikasi Klien"]
    IAM -->|Socialite & Google 2FA| GOOGLE["Google OAuth / Authenticator"]
    IAM -->|"absensi:sync (last_api_id)"| OLDAPI["API Absensi Lama (sso.cwcu.ac.id)"]
    IAM -->|Bulk & Manual Slip Gaji| WAAPI["WA API Gateway (119.82.242.147:3001)"]
    IAM -->|Storage & Fallback Route| DB[("MySQL / MariaDB")]
```

### B. Entity Relationship Diagram (ERD) Inti

```mermaid
erDiagram
    USERS ||--o| KARYAWAN : "user_id_login"
    USERS }o--o{ UNIT_KERJAS : "unit_kerja_penanggung_jawab"
    UNIT_KERJAS ||--o{ KARYAWAN : "unit_kerja_id"
    UNIT_KERJAS ||--o{ UNIT_KERJA_ITEMS : "unit_kerja_id"

    KARYAWAN ||--o{ ABSENSIS : "datauser_id"
    KARYAWAN ||--o{ CUTIS : "user_id"
    KARYAWAN ||--o{ PERIZINANS : "user_id"
    KARYAWAN ||--o{ REKAP_GAJI : "karyawan_id"
    PERIODE_GAJIS ||--o{ REKAP_GAJI : "periode_gaji_id"
    REKAP_GAJI ||--o{ DETAIL_GAJI_PERIODES : "rekap_gaji_id"
    JENIS_CUTIS ||--o{ CUTIS : "jenis_cuti"
    ABSENSI_SYNC_STATES ||--o{ ABSENSIS : "tracks last_api_id"

    USERS ||--o{ ACTIVITY_POSTS : "user_id"
    UNIT_KERJAS ||--o{ ACTIVITY_POSTS : "unit_kerja_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_ATTACHMENTS : "post_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_MENTIONS : "post_id"
    USERS ||--o{ ACTIVITY_POST_MENTIONS : "mentioned_user_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_REACTIONS : "post_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_COMMENTS : "post_id"
    USERS ||--o{ NOTIFICATIONS : "notifiable_id"

    USERS ||--o{ PROGRAM_ACTION_PLANS : "pic_user_id"
    USERS ||--o{ PROGRAM_REALIZATIONS : "reported_by"
    USERS ||--o{ EXECUTIVE_DISPOSITIONS : "sender_id"
    USERS ||--o{ AMIA_AUDITOR_ASSIGNMENTS : "auditor_user_id"
    USERS ||--o{ OBE_OUTCOME_ASSESSMENTS : "submitted_by"
    USERS ||--o{ ATTENDANCES : "user_id"
```
