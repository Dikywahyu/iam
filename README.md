# SSO-IAM — Cloud-Native Single Sign-On & Identity Access Management Ecosystem (CWCU)

> **Rujukan Resmi Publikasi Jurnal:**
> **Judul:** *Design and Implementation of a Cloud-Native Single Sign-On and Identity Access Management (SSO-IAM) Architecture: Centralized Access Governance for Higher Education Ecosystems Integrating Human Resource Management, Rectorate Work Programs, and Institutional Utilities*
> **Penulis:** Diky Wahyu Surya Pratama — Program Studi Magister Teknologi Informasi (NIM: `257110018`), Universitas Teknologi Digital Indonesia (UTDI), Yogyakarta, Indonesia
> **Portal Produksi:** [https://iam.cwcu.ac.id](https://iam.cwcu.ac.id) | **Repositori:** [https://github.com/Dikywahyu/iam](https://github.com/Dikywahyu/iam)

Portal terpadu berbasis **Laravel 12** (`PHP ^8.2`) dengan pola arsitektur **Cloud-Native Modular Monolith** yang berperan sebagai *single source of truth* untuk autentikasi terfederasi (**OAuth 2.0**, **Google Socialite**, **2FA TOTP**) dan tata kelola otorisasi terpusat (**RBAC/PBAC** + kontrol kontekstual berbasis unit kerja). Sistem ini mengintegrasikan ekosistem layanan **Universitas Cipta Wacana (CWCU)** yang mencakup **Core SSO-IAM**, **Program Kerja Rektor (SPMI, AMIA, OBE)**, **Kepegawaian (HRIS) & Penggajian**, **Campus Activity Feed**, serta **Utilitas Digital Kampus**.

---

## Daftar Isi

1. [Ringkasan Abstrak & Kontribusi Jurnal](#1-ringkasan-abstrak--kontribusi-jurnal)
2. [Arsitektur Cloud-Native, Keamanan Zero Trust & FinOps](#2-arsitektur-cloud-native-keamanan-zero-trust--finops)
3. [Detail Aplikasi, Modul & Proses Bisnis](#3-detail-aplikasi-modul--proses-bisnis)
   - [3.1 Core SSO & IAM Hub](#31-core-sso--iam-hub)
   - [3.2 Program Kerja Rektor, SPMI, AMIA & OBE](#32-program-kerja-rektor-spmi-amia--obe)
   - [3.3 Kepegawaian (HRIS), SOTK, Cuti/Izin, Absensi GPS & Penggajian](#33-kepegawaian-hris-sotk-cutiizin-absensi-gps--penggajian)
   - [3.4 Campus Activity Feed (Laporan Kinerja Harian)](#34-campus-activity-feed-laporan-kinerja-harian)
   - [3.5 Apps & Utilitas Digital Kampus](#35-apps--utilitas-digital-kampus)
4. [Entity Relationship Diagram (ERD) Lintas-Domain](#4-entity-relationship-diagram-erd-lintas-domain)
5. [Referensi API & Endpoint Utama](#5-referensi-api--endpoint-utama)
6. [Hasil Evaluasi, Pengujian Keamanan, Load Testing & FinOps](#6-hasil-evaluasi-pengujian-keamanan-load-testing--finops)
7. [Instalasi, Konfigurasi & Maintenance](#7-instalasi-konfigurasi--maintenance)
8. [Sitasi (Citation)](#8-sitasi-citation)

---

## 1. Ringkasan Abstrak & Kontribusi Jurnal

Transformasi digital di perguruan tinggi sering terhambat oleh aplikasi yang berjalan secara *siloed* (terpisah), yang memicu duplikasi identitas pengguna, ketidakselarasan struktur organisasi antar-sistem, lemahnya kontrol otorisasi lintas-aplikasi, serta tingginya biaya pemeliharaan infrastruktur.

**SSO-IAM CWCU** mengatasi permasalahan tersebut melalui tiga kontribusi utama:
1. **Metodologi Rekayasa Cloud-Native 5 Fase** berbasis *Design Science Research (DSR)*: (1) Analisis Kebutuhan Multi-Domain & Tata Kelola Akses, (2) Desain Arsitektur Cloud-Native & Zero Trust, (3) Implementasi Modular, Kontainerisasi & CI/CD, (4) Rekayasa HA/DR, Observabilitas & FinOps, serta (5) Verifikasi Fungsional, *Load Testing*, dan Evaluasi Biaya.
2. **Arsitektur Cloud-Native Modular Monolith** berbasis Laravel 12 yang memisahkan domain ke dalam **5 klaster migrasi independen** (`database/migrations/{kanban,apps,Kepegawaian,activity,Rektor}` yang didaftarkan di `AppServiceProvider`), memadukan **OAuth 2.0 RS256** (`Laravel Passport`), **2FA TOTP** (`pragmarx/google2fa-laravel`), **RBAC/PBAC** (`Spatie Laravel Permission` dual-guard `web` & `api`), serta isolasi jaringan **3-Tier Multi-AZ VPC**.
3. **Validasi Empiris**: tingkat kelulusan **100%** pada 6 skenario pengujian matriks keamanan & proses bisnis (`TEST-01`–`TEST-06`), latensi *p95* **68 ms** pada endpoint profil OAuth 2.0 (`500 VU`) dan **134 ms** pada SSO login (`250 VU`) dengan *error rate* **0.00%**, serta efisiensi biaya cloud bulanan hingga **53,1%** melalui strategi **FinOps**.

---

## 2. Arsitektur Cloud-Native, Keamanan Zero Trust & FinOps

### 2.1 Topologi Ekosistem & Aliran Trafik

```mermaid
flowchart LR
    U["Dosen, Tendik, Pimpinan & Mahasiswa"] -->|HTTPS / TLS 1.3| EDGE["Cloudflare WAF + API Gateway (120 req/min, X-Request-ID) + ALB"]
    SIAKAD["SIAKAD & Aplikasi Klien (OAuth 2.0)"] -->|Authorization Code & Bearer Token| EDGE
    EDGE -->|HTTP / FastCGI| APP["Stateless App Cluster (Nginx + PHP-FPM 8.3 / Laravel 12)"]

    subgraph MODULES["Modular Monolith Bounded Contexts"]
        direction TB
        M1["Core SSO-IAM Hub (Passport RS256, Socialite, 2FA, Spatie RBAC)"]
        M2["Program Kerja Rektor (Renstra, IKU, Kanban LPM, AMIA, OBE)"]
        M3["Kepegawaian HRIS (SOTK, Cuti, GPS 150m, Payroll)"]
        M4["Campus Activity Feed & Digital Apps (QR, PDF Stamp, Shortlink)"]
    end

    APP --- MODULES
    APP -->|Async Jobs| WORKER["Laravel Queue Worker (Redis)"]
    CRON["Laravel Scheduler (absensi:sync hourly)"] -->|Checkpoint| DB[("Managed MySQL 8.0 Primary + Sync Standby")]
    APP -->|TCP 3306 TLS| DB
    APP -->|TCP 6379| REDIS[("Redis 7 Session, Cache & Queue")]
    APP -->|HTTPS / S3| S3["Object Storage / /storage Fallback"]
    WORKER -->|Bulk / Manual Slip| WA["WhatsApp API Gateway"]
    CRON -->|last_api_id| OLDAPI["API Absensi Kampus"]
```

### 2.2 Ringkasan Tech Stack

| Lapisan | Teknologi & Paket Utama (`composer.json`) |
|---|---|
| **Backend Framework** | Laravel `^12.0`, PHP `^8.2` |
| **Autentikasi & SSO** | `laravel/passport` (`^13.7`, RS256), `laravel/sanctum` (`^4.0`), `laravel/socialite` (`^5.27`), `pragmarx/google2fa-laravel` (`^3.0`) |
| **Otorisasi & Audit** | `spatie/laravel-permission` (`^6.25`, guard `web` & `api`), `spatie/laravel-activitylog` (`^4.12`), `SystemActivityLog` |
| **Dokumen, QR & Keamanan ID** | `setasign/fpdi` (`^2.6`), `setasign/fpdf` (`^1.9`), `chillerlan/php-qrcode` (`^6.0`), `bacon/bacon-qr-code` (`^3.1`), `vinkla/hashids` (`^13.0`), `intervention/image` (`^4.1`) |
| **Dokumentasi API** | `dedoc/scramble` (`^0.13.22`) |
| **Database & Cache** | MySQL 8.0 / MariaDB (ACID), Redis 7 (Session, Cache, Rate Limit, Queue) |
| **Frontend** | Blade, Bootstrap, DataTables, Select2, ApexCharts, SortableJS (`public/dist/`) |

### 2.3 Kepatuhan Twelve-Factor App & Zero Trust Security

1. **Twelve-Factor App**: Konfigurasi dieksternalisasi via `.env`, *stateless* PHP-FPM (`SESSION_DRIVER=redis`), pemisahan proses (*web*, `queue:work`, `schedule:run`), log terstruktur ke `stderr` & tabel audit, serta tugas administratif via Artisan CLI.
2. **Zero Trust & Isolasi Jaringan (3-Tier Multi-AZ VPC `10.20.0.0/16`)**:
   - **Tier 1 (Public Subnets)**: hanya ALB, API Gateway (`sg-edge`), dan NAT Gateway.
   - **Tier 2 (Private App Subnets)**: kontainer web (`sg-app`) dan worker (`sg-worker`, *zero ingress*) tanpa IP publik.
   - **Tier 3 (Private Isolated Data Subnets)**: MySQL 8.0 (`sg-db`, TCP `3306`) dan Redis 7 (`sg-redis`, TCP `6379`) tanpa rute internet; akses S3 & Secrets Manager melalui PrivateLink VPC Endpoints.
3. **Pengamanan Aplikasi**: Kunci asimetris RSA-2048 (Passport), enkripsi AES-256-CBC, hashing Bcrypt/Argon2id, penyamaran ID publik menggunakan `vinkla/hashids`, pembatasan geofence GPS **Haversine 150 meter**, serta pencatatan audit penuh pada setiap aksi sensitif termasuk mode **Impersonate**.

### 2.4 High Availability (HA/DR), Observabilitas & FinOps

| Komponen | Target SLA | RTO | RPO | Strategi HA / DR |
|---|---|---|---|---|
| **Core SSO-IAM** | 99.95% | < 5 menit | 0 menit | Pod *stateless* Multi-AZ aktif-aktif + *health check* `/up` |
| **MySQL 8.0 (SQL)** | 99.90% | < 10 menit | < 5 menit | Multi-AZ Sync Standby + *daily snapshot* & PITR *binlog* |
| **Redis 7 (NoSQL)** | 99.90% | < 5 menit | < 1 menit | Replication Group *auto-promotion* + persistensi AOF |
| **Object Storage (S3)** | 99.99% | < 15 menit | 0 menit | Replikasi lintas-AZ, *versioning* & rute fallback `/storage/{path}` |

- **Observabilitas 3 Pilar**: Agregasi log (*Grafana Loki*), metrik (*Prometheus + Grafana*), dan *distributed tracing* (`X-Request-ID` + *OpenTelemetry PHP*).
- **FinOps**: *Scheduled auto-scaling* mengikuti jam sibuk kampus (07:00–16:00 WIB) dan *S3 lifecycle tiering* arsip > 180 hari menurunkan estimasi biaya bulanan dari **USD 320,00** menjadi **USD 150,00** (**hemat 53,1%**).

---

## 3. Detail Aplikasi, Modul & Proses Bisnis

### 3.1 Core SSO & IAM Hub

Bertindak sebagai pusat identitas terfederasi bagi seluruh aplikasi internal maupun eksternal (seperti SIAKAD dan SPMB).

- **Fitur Utama**:
  - **Autentikasi Multi-Mekanisme**: Login kredensial lokal, **Google Workspace SSO** (`SocialiteController` di `/auth/google`), dan **Google Authenticator 2FA TOTP** (`TwoFactorAuthController` di `/auth/2fa/setup`).
  - **OAuth 2.0 Server (Laravel Passport)**: Manajemen klien OAuth2 (`PassportClientController` di `/admin/api-clients`), penerbitan token akses bertanda tangan **RS256**, dan *Single Logout (SLO)*.
  - **Tata Kelola Role & Permission**: Manajemen User (`/admin/users/data`), Role (`/admin/roles`), dan Permission (`/admin/permissions`) berbasis Spatie dengan sinkronisasi otomatis ke guard `web` dan `api`, serta pembersihan cache IAM (`/admin/clear-cache`).
  - **Sinkronisasi Role Lintas-Sistem**: Endpoint untuk memperbarui atau mengklaim role user dari SIAKAD secara *real-time*.

- **Proses Bisnis Alur OAuth 2.0 SSO & Sinkronisasi Role**:

```mermaid
sequenceDiagram
    autonumber
    actor U as Pengguna (Dosen/Tendik/Mahasiswa)
    participant C as Aplikasi Klien (SIAKAD)
    participant IAM as SSO-IAM Portal (Passport RS256)
    participant DB as MySQL & Spatie RBAC

    U->>C: Klik "Login dengan SSO CWCU"
    C->>IAM: Redirect /oauth/authorize (client_id, redirect_uri, scope, state)
    IAM->>U: Tampilkan form Login / Google Socialite + Verifikasi 2FA TOTP
    U->>IAM: Kirim kredensial & kode OTP valid
    IAM->>DB: Validasi user, status aktif, roles & permissions (web/api)
    IAM->>U: Tampilkan layar persetujuan (SSOAuthorizeResponse)
    IAM-->>C: Redirect callback dengan Authorization Code
    C->>IAM: POST /oauth/token (code + client_secret)
    IAM-->>C: Access Token (JWT RS256) + Refresh Token
    C->>IAM: GET /api/user-profile (Authorization: Bearer Token)
    IAM-->>C: JSON Profil User, Roles & Permissions
    opt Klaim / Sinkronisasi Role dari SIAKAD
        C->>IAM: POST /api/update-claimed-role atau /api/v1/sync-role-siakad
        IAM->>DB: Sinkronisasi Spatie Role (guard web & api)
    end
```

- **Matriks Role & Kontrol Akses Kontekstual**:

| Role IAM | Otoritas & Permission Utama | Mekanisme Kontrol Kontekstual |
|---|---|---|
| **Super Admin** | Akses penuh SSO-IAM, OAuth2 API Clients, Master Cuti, Rektorat, HRIS & Apps | `Gate::before` + audit log penuh termasuk sesi *Impersonate* |
| **Rektor** | `rektor-dashboard-list`, Kanban, Program Kerja, Disposisi, Campus Feed Eksekutif | Agregasi KPI lintas unit & mode simulasi pejabat (*Impersonate*) teraudit |
| **Tim Mutu (LPM)** | `rektor-realisasi-verify`, AMIA, OBE, Pilar & Renstra | Verifikasi *drag-and-drop* bukti akreditasi & manajemen siklus audit AMIA |
| **Dekan / Kaprodi (PJ Unit)** | Target unit, realisasi, disposisi, OBE & persetujuan cuti unit | Dibatasi oleh pivot `unit_kerja_penanggung_jawab` (hanya data unitnya) |
| **Admin Kepegawaian** | Data karyawan, SOTK, jenis cuti, absensi, payroll & slip WA | Otoritas HRIS lintas unit & eskalasi persetujuan cuti bila PJ berhalangan |
| **Dosen / Tendik** | Pengajuan cuti/izin pribadi, absensi GPS 150 m, portal slip gaji & Activity Feed | Dibatasi kepemilikan `user_id` & konfigurasi `cuti.allowed_roles` |

---

### 3.2 Program Kerja Rektor, SPMI, AMIA & OBE

Modul manajemen strategis dan penjaminan mutu perguruan tinggi yang menghubungkan rencana strategis rektorat hingga ketercapaian kurikulum program studi.

- **Sub-Modul & Fitur**:
  1. **Master Referensi Dinamis (`/rektor/master/referensi`)**: 9 kategori referensi terkonfigurasi (*Status Progres Traffic Light*, *Satuan Target*, *Kategori IKU/IKT*, *Jenis Bukti*, *Prioritas Program*, *Status Verifikasi LPM*, *Kategori Temuan AMIA*, *Status PTK AMIA*, dan *Domain CPL OBE*).
  2. **Periode Renstra (`/rektor/master/periode-renstra`)** & **Pilar Strategis / IKU (`/rektor/master/pilar-iku`)**: Hierarki 3 level (*Misi/Pilar* → *Sasaran Strategis* → *IKU/IKT*).
  3. **Program Kerja & Cascading Target Unit (`/rektor/program-kerja`)**: Penurunan program rektor ke unit pelaksana lengkap dengan breakdown triwulan (**Q1–Q4**), pagu anggaran **RKAT**, dan **Rencana Aksi** operasional.
  4. **Kanban Progres Unit (`/rektor/monitoring/kanban-unit`) & Realisasi (`/rektor/monitoring/realisasi`)**: Unit pelaksana mengunggah capaian fisik, serapan anggaran, dan bukti dukung (PDF/gambar/link dengan *tag* Kriteria BAN-PT/LAM); tim **LPM** melakukan verifikasi *drag-and-drop* antar kolom status.
  5. **Simulasi Pejabat (*Impersonate*)**: `Super Admin` & `Rektor` dapat meninjau papan Kanban dari sudut pandang PJ Unit tertentu (`ImpersonateController`), dengan banner peringatan dan pencatatan otomatis ke `system_activity_logs`.
  6. **Dashboard Eksekutif (`/rektor/dashboard`) & Disposisi Pimpinan (`/rektor/monitoring/disposisi`)**: Grafik donat *Traffic Light*, *Leaderboard* capaian unit, matriks monitoring target, serta pengiriman instruksi/disposisi berbatas waktu (*deadline*) ke unit yang tertinggal.
  7. **Audit Mutu Internal Akademik — AMIA (`/rektor/amia/audit-mutu`)**: Pengelolaan Periode Audit & **RTM** (*Rapat Tinjauan Manajemen*), penugasan tim auditor (*auditor assignment*), serta kertas kerja temuan berbasis **PLOR** (`KS`/`OB`/`KTS`) dan tindak lanjut **PTK** (*Permintaan Tindakan Koreksi*).
  8. **Ketercapaian OBE & CPL (`/rektor/obe/ketercapaian-cpl`)**: Pendaftaran rumusan CPL Program Studi, *passing score*, pengukuran per *cohort*/semester, evaluasi, dan rencana **CQI** (*Continuous Quality Improvement*).

- **Proses Bisnis Siklus Strategis & Penjaminan Mutu**:

```mermaid
flowchart TD
    A["1. Master Referensi (9 Kategori) & Periode Renstra"] --> B["2. Hierarki Pilar Strategis -> Sasaran -> IKU/IKT"]
    B --> C["3. Program Kerja Rektor & Cascading Target Unit (Q1-Q4 + RKAT)"]
    C --> D["4. Rencana Aksi & Pelaporan Realisasi + Bukti (Tag Akreditasi)"]
    D --> E{"5. Verifikasi Kanban oleh LPM"}
    E -->|Revisi / Belum Lengkap| D
    E -->|Terverifikasi / Valid| F["6. Dashboard Eksekutif & Leaderboard Unit"]
    F -->|Capaian Tertinggal| G["Disposisi Pimpinan + Deadline -> Tindak Lanjut Unit"]
    G --> D
    F --> H["7. Siklus AMIA (Audit, Temuan PLOR, PTK & RTM)"]
    B --> I["8. Pengukuran OBE / CPL Prodi & CQI"]
```

---

### 3.3 Kepegawaian (HRIS), SOTK, Cuti/Izin, Absensi GPS & Penggajian

Mengelola siklus hidup data pegawai, tata kelola organisasi, kehadiran, cuti, hingga distribusi slip gaji.

- **Sub-Modul & Fitur**:
  1. **Data Karyawan & Relasi (`/kepegawaian/karyawan`)**: CRUD pegawai (terhubung `1:1` ke `users` via `user_id_login`), riwayat pendidikan, keluarga, jabatan fungsional, *NIP Mesin*, ekspor Excel, serta 2 grafik evaluasi cuti & izin (tren bulanan & komposisi jenis cuti).
  2. **Unit Kerja & Cetak SOTK (`/kepegawaian/unit-kerja`)**: Struktur hierarkis unit kerja (`parent_id`), penugasan Penanggung Jawab (`unit_kerja_penanggung_jawab`), serta **7 Aspek Tata Kelola/OTK** (*Deskripsi, Azas Peraturan, Tugas, Fungsi, Wewenang, Tanggung Jawab, Hubungan Kerja*) pada `unit_kerja_items` yang dapat ditautkan ke unit internal maupun pihak eksternal (*YLPT-UI, Senat, LLDIKTI*). Tersedia cetak dokumen **SOTK A4** (`/kepegawaian/unit-kerja/{id}/cetak-sotk`) lengkap dengan *Perjanjian Kinerja* dan *Penetapan Kinerja*.
  3. **Master Jenis Cuti (`/kepegawaian/jenis-cuti`)**: Pengaturan jenis cuti dinamis (`jenis_cutis`) dan kuota (default Cuti Tahunan: **12 hari/tahun**, maks **2 hari/bulan**; ditambah cuti khusus seperti Melahirkan 90 hari, Menikah 3 hari, Ibadah 45 hari, Sakit 14 hari, dll.).
  4. **Cuti & Perizinan (`/kepegawaian/cuti`, `/kepegawaian/perizinan`)**: Pengajuan mandiri oleh role yang diizinkan (`cuti.allowed_roles` di `config/kepegawaian.php`), persetujuan ketat oleh **Penanggung Jawab Unit Kerja** (khusus unitnya) atau **Kepegawaian** (eskalasi lintas unit), lengkap dengan notifikasi ganda & 4 kartu ringkasan kuota di dashboard.
  5. **Absensi Sinkronisasi API & GPS Dashboard (`/kepegawaian/absensi`)**:
     - Sinkronisasi terjadwal setiap jam (`php artisan absensi:sync`) dari API absensi kampus menggunakan *checkpoint* `last_api_id` pada tabel `absensi_sync_states`.
     - **Absensi Masuk/Keluar GPS Dashboard** khusus role `Tendik` dan `Dosen`, divalidasi dengan rumus **Haversine** dalam radius maksimal **150 meter** dari koordinat kampus CWCU (`-8.0228469, 112.6244538`), disertai widget **Total Jam Kerja Minggu Ini**.
  6. **Penggajian & Portal Slip Gaji (`/kepegawaian/rekap-gaji`, `/portal-gaji`)**: Pengelolaan komponen gaji, periode gaji, import/input gaji karyawan per periode, generate rekap, tombol ACC massal/reset periode, cetak slip, serta pengiriman notifikasi **WhatsApp Bulk & Manual** via `WhatsAppService`. Slip berstatus *Pending* otomatis disembunyikan dari portal karyawan.

- **Proses Bisnis Persetujuan Cuti & Absensi/Payroll**:

```mermaid
flowchart LR
    subgraph CUTI["Alur Pengajuan & Persetujuan Cuti"]
        C1["Pegawai Ajukan Cuti (Cek Role & Kuota)"] --> C2["Notifikasi ke PJ Unit & Kepegawaian"]
        C2 --> C3{"Persetujuan PJ Unit / Eskalasi Kepegawaian"}
        C3 -->|ACC| C4["Potong Kuota (jika Tahunan) & Update Status"]
        C3 -->|Tolak| C5["Notifikasi Penolakan + Alasan"]
    end

    subgraph PAYROLL["Alur Absensi & Penggajian"]
        P1["Absensi GPS (<=150m) + Sync Mesin (absensi:sync)"] --> P2["Rekap Jam Kerja & Kehadiran"]
        P2 --> P3["Input Komponen & Generate Rekap Gaji Periode"]
        P3 --> P4["ACC Massal oleh Kepegawaian / BAUK"]
        P4 --> P5["Kirim Notifikasi WA Bulk & Buka Akses /portal-gaji"]
    end
```

---

### 3.4 Campus Activity Feed (Laporan Kinerja Harian)

Platform pelaporan kinerja harian berbasis sosial media internal (`/campus-feed`) untuk role `Dosen`, `Tendik`, dan `Super Admin`.

- **Fitur Utama**:
  - **Tata Letak 3 Kolom**: Kolom kiri (profil, statistik bulanan, *streak* aktif, ekspor pribadi), kolom tengah (*Quick Activity Composer* + *Timeline Feed*), kolom kanan (filter cepat Role/Unit, `#hashtag` populer, dan *Leaderboard* pegawai paling aktif).
  - **Composer**: Mendukung tagar (`#Tridharma`, `#Pengajaran`, `#Penelitian`, `#PelayananAkademik`, `#Administrasi`, `#Rapat`), unggah maks **4 foto** dan **1 PDF**, opsi visibilitas (`public`, `unit`, `leadership`), serta **`@mention` autocomplete** yang memicu `ActivityMentionNotification`.
  - **Interaksi & Analitik**: 5 reaksi positif (`👏`, `🔥`, `💡`, `👍`, `❤️`), komentar *inline*, ekspor rekap ke **PDF A4 / Excel**, serta **Dashboard Eksekutif (`/campus-feed/executive`)** dengan grafik ApexCharts harian & per unit untuk `Rektor`, `Kepegawaian`, `Dekan`, dan `Super Admin`.

---

### 3.5 Apps & Utilitas Digital Kampus

Kumpulan layanan mikro internal untuk menunjang operasional harian kampus:

| Utilitas | Endpoint Utama | Fungsi & Teknologi |
|---|---|---|
| **Kegiatan & Presensi QR Publik** | `/apps/activities`, `/presensi/{token}` | Pembuatan agenda & sesi pertemuan, layar QR Code (`/apps/sessions/{session}/qr-display`), presensi peserta internal/tamu tanpa login, serta ekspor rekap Excel/PDF (`/apps/attendances`). |
| **Berita Acara Digital** | `/apps/activity-reports`, `/verify-report/{token}` | Penyusunan notulensi kegiatan, cetak PDF, pengesahan digital, dan verifikasi keaslian QR tanda tangan secara publik. |
| **Validasi Dokumen & Stempel QR PDF** | `/document-validations`, `/verify/{short_code}` | Unggah PDF, penempatan posisi stempel QR secara *drag-and-drop* (`setasign/fpdi` + `fpdf`), dan penyamaran ID dengan `vinkla/hashids`. |
| **Short Link & QR Generator** | `/short-links`, `/s/{kode}` | Pemendek URL institusional `domain/s/{kode}` dengan generator QR Code instan. |
| **Kanban Board Kolaboratif** | `/kanban` | Papan tugas fleksibel lintas tim dengan manajemen anggota board (`kanban_board_members`) dan *drag-and-drop* stage. |
| **Panduan Penggunaan & Pencarian Cepat** | `/tutorial`, Sidebar `Ctrl + K` | Panduan interaktif yang disaring otomatis sesuai role/permission/status PJ Unit (`TutorialController`), plus pencarian menu cepat di *left sidebar*. |

---

## 4. Entity Relationship Diagram (ERD) Lintas-Domain

Database menggunakan skema relasional ACID pada MySQL 8.0 dengan 5 klaster migrasi modular yang terpusat pada tabel `users` sebagai hub identitas SSO-IAM:

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : "Spatie RBAC (web & api)"
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "has"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "granted to"
    USERS ||--o{ OAUTH_ACCESS_TOKENS : "Passport RS256"

    USERS ||--o| KARYAWANS : "user_id_login (1:1)"
    USERS }o--o{ UNIT_KERJAS : "unit_kerja_penanggung_jawab (N:M)"
    UNIT_KERJAS ||--o{ UNIT_KERJAS : "parent_id (Hierarki)"
    UNIT_KERJAS ||--o{ UNIT_KERJA_ITEMS : "7 Aspek SOTK"
    UNIT_KERJAS ||--o{ KARYAWANS : "unit_kerja_id"

    KARYAWANS ||--o{ ABSENSIS : "datauser_id"
    ABSENSI_SYNC_STATES ||--o{ ABSENSIS : "checkpoint last_api_id"
    KARYAWANS ||--o{ CUTIS : "user_id"
    JENIS_CUTIS ||--o{ CUTIS : "jenis_cuti"
    KARYAWANS ||--o{ PERIZINANS : "user_id"
    KARYAWANS ||--o{ REKAP_GAJI : "karyawan_id"
    PERIODE_GAJIS ||--o{ REKAP_GAJI : "periode_gaji_id"
    REKAP_GAJI ||--o{ DETAIL_GAJI_PERIODES : "rekap_gaji_id"

    RENSTRA_PERIODS ||--o{ STRATEGIC_PILLARS : "renstra_id"
    RENSTRA_PERIODS ||--o{ RECTOR_PROGRAMS : "renstra_id"
    STRATEGIC_PILLARS ||--o{ RECTOR_PROGRAMS : "pilar_id"
    RECTOR_PROGRAMS ||--o{ PROGRAM_UNIT_TARGETS : "program_id"
    UNIT_KERJAS ||--o{ PROGRAM_UNIT_TARGETS : "unit_kerja_id"
    PROGRAM_UNIT_TARGETS ||--o{ PROGRAM_ACTION_PLANS : "target_id"
    PROGRAM_UNIT_TARGETS ||--o{ PROGRAM_REALIZATIONS : "target_id"
    PROGRAM_REALIZATIONS ||--o{ PROGRAM_EVIDENCES : "realization_id"
    PROGRAM_UNIT_TARGETS ||--o{ EXECUTIVE_DISPOSITIONS : "target_id"

    RENSTRA_PERIODS ||--o{ AMIA_AUDIT_PERIODS : "renstra_id"
    AMIA_AUDIT_PERIODS ||--o{ AMIA_AUDITOR_ASSIGNMENTS : "period_id"
    AMIA_AUDIT_PERIODS ||--o{ AMIA_FINDINGS : "period_id"
    UNIT_KERJAS ||--o{ OBE_PROGRAM_OUTCOMES : "prodi_unit_id"
    OBE_PROGRAM_OUTCOMES ||--o{ OBE_OUTCOME_ASSESSMENTS : "outcome_id"

    USERS ||--o{ ACTIVITY_POSTS : "user_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_ATTACHMENTS : "post_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_MENTIONS : "post_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_REACTIONS : "post_id"
    ACTIVITY_POSTS ||--o{ ACTIVITY_POST_COMMENTS : "post_id"

    ACTIVITIES ||--o{ ACTIVITY_SESSIONS : "activity_id"
    ACTIVITY_SESSIONS ||--o{ ATTENDANCES : "session_id"
    ACTIVITIES ||--o{ ACTIVITY_REPORTS : "activity_id"
    USERS ||--o{ DOCUMENT_VALIDATIONS : "user_id"
    USERS ||--o{ SHORT_LINKS : "user_id"
    KANBAN_BOARDS ||--o{ KANBAN_STAGES : "board_id"
    KANBAN_STAGES ||--o{ KANBAN_TASKS : "stage_id"
```

---

## 5. Referensi API & Endpoint Utama

### 5.1 REST API Terfederasi (`routes/api.php`)

| Method | Endpoint | Guard / Proteksi | Fungsi |
|---|---|---|---|
| `POST` | `/api/v1/login-client` | `check.api.host` | Login non-stateful khusus aplikasi klien |
| `GET` | `/api/user-profile` | `auth:api` (Passport) | Mengembalikan profil user, `roles`, dan `permissions` Spatie |
| `GET` | `/api/user` | `auth:api` (Passport) | Alias endpoint profil user terautentikasi |
| `POST` | `/api/v1/logout-client` | `auth:api` (Passport) | *Single Logout (SLO)* token klien |
| `POST` | `/api/update-claimed-role` | `auth:api` (Passport) | Klaim/perbarui role user dari SIAKAD secara dinamis (`exists:roles,name`) |
| `POST` | `/api/v1/sync-role-siakad` | Secret Header Token | Sinkronisasi role user antar-server dari SIAKAD |

### 5.2 Endpoint Web Utama per Domain

- **Autentikasi & Admin IAM**: `/auth/login`, `/auth/google`, `/auth/2fa/setup`, `/admin/users/data`, `/admin/roles`, `/admin/permissions`, `/admin/api-clients`
- **Program Kerja Rektor, AMIA & OBE**: `/rektor/dashboard`, `/rektor/monitoring/kanban-unit`, `/rektor/program-kerja`, `/rektor/monitoring/realisasi`, `/rektor/monitoring/disposisi`, `/rektor/amia/audit-mutu`, `/rektor/obe/ketercapaian-cpl`
- **Kepegawaian (HRIS)**: `/kepegawaian/karyawan`, `/kepegawaian/unit-kerja`, `/kepegawaian/jenis-cuti`, `/kepegawaian/cuti`, `/kepegawaian/perizinan`, `/kepegawaian/absensi`, `/kepegawaian/rekap-gaji`, `/portal-gaji`
- **Activity Feed & Utilitas**: `/campus-feed`, `/campus-feed/executive`, `/apps/activities`, `/presensi/{token}`, `/apps/activity-reports`, `/verify-report/{token}`, `/document-validations`, `/verify/{short_code}`, `/short-links`, `/s/{kode}`, `/kanban`, `/tutorial`

---

## 6. Hasil Evaluasi, Pengujian Keamanan, Load Testing & FinOps

### 6.1 Pengujian Fungsional & Matriks Role-Permission (`TEST-01` – `TEST-06`)

| ID | Skenario Pengujian | Hasil Observasi | Status |
|---|---|---|---|
| `TEST-01` | OAuth 2.0 SSO ke SIAKAD + 2FA TOTP | Token RS256 diterbitkan; `/api/user-profile` mengembalikan roles & permissions valid | **PASS** |
| `TEST-02` | Isolasi Kanban Unit (Kaprodi) | Hanya kartu program unit prodi terkait yang tampil; unit lain terblokir | **PASS** |
| `TEST-03` | Drag-and-drop verifikasi Kanban oleh Non-LPM | Permintaan AJAX ditolak dengan **HTTP 403 Forbidden** | **PASS** |
| `TEST-04` | Simulasi Pejabat (*Impersonate*) oleh Rektor | Konteks beralih dengan banner peringatan & tercatat di `system_activity_logs` | **PASS** |
| `TEST-05` | Geofence GPS Haversine (jarak 320 m) | Absensi ditolak dengan notifikasi di luar radius (> 150 m) | **PASS** |
| `TEST-06` | Storage fallback tanpa symlink | Rute `/storage/{path}` menyajikan berkas dengan MIME header yang akurat | **PASS** |

### 6.2 Hasil *Load Testing* Endpoint Kritis

| Endpoint | Virtual Users (VU) | Total Request | Rata-rata | Latensi *p95* | Target NFR-01 | Error Rate |
|---|---|---|---|---|---|---|
| `POST /auth/login` | 250 | 5.000 | 78 ms | **134 ms** | < 150 ms | **0.00%** |
| `GET /api/user-profile` | 500 | 15.000 | 34 ms | **68 ms** | < 150 ms | **0.00%** |
| `GET /rektor/dashboard` | 150 | 3.000 | 185 ms | **340 ms** | < 1.200 ms | **0.00%** |
| `POST /presensi/{token}` | 400 | 8.000 | 62 ms | **118 ms** | < 150 ms | **0.00%** |

### 6.3 Analisis Optimasi Biaya Cloud (FinOps)

| Komponen Cloud | Arsitektur Konvensional | FinOps SSO-IAM | Penghematan |
|---|---|---|---|
| Compute (App & Worker) | \$115.00 | \$52.00 | 54.8% |
| Managed Database (MySQL) | \$130.00 | \$68.00 | 47.7% |
| In-Memory Cache (Redis) | \$45.00 | \$18.00 | 60.0% |
| Object Storage & Backup | \$12.00 | \$5.00 | 58.3% |
| Bandwidth, CDN & DNS | \$18.00 | \$7.00 | 61.1% |
| **TOTAL ESTIMASI / BULAN** | **\$320.00** | **\$150.00** | **53.1%** |

---

## 7. Instalasi, Konfigurasi & Maintenance

### 7.1 Prasyarat Sistem
- **PHP** `^8.2` (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `gd`, `redis`, `bcmath`, `zip`)
- **Composer** `^2.x`, **Node.js** `^18+` & **NPM**
- **MySQL 8.0+** / MariaDB & **Redis 7+** (direkomendasikan untuk produksi)

### 7.2 Setup Awal

```bash
# 1. Clone repositori
git clone https://github.com/Dikywahyu/iam.git
cd iam

# 2. Instal dependensi PHP & aset frontend
composer install --no-dev --optimize-autoloader
npm install && npm run build

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan variabel penting pada `.env`:
- **Database & Cache**: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta `SESSION_DRIVER=redis`, `QUEUE_CONNECTION=redis`, `CACHE_STORE=redis`.
- **Google Socialite & External APIs**: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`, `WA_API_URL`, `WA_API_KEY`.

```bash
# 4. Jalankan migrasi seluruh klaster modular & buat kunci RSA Passport
php artisan migrate --force
php artisan passport:keys

# 5. (Opsional) Seed data demo Campus Activity Feed
php artisan db:seed --class=CampusActivitySeeder

# 6. Buat symlink storage (jika symlink diblokir hosting, fallback route /storage/{path} otomatis aktif)
php artisan storage:link
```

### 7.3 Perintah Artisan Kustom & Penjadwalan (`routes/console.php`)

```bash
# Sinkronisasi absensi menggunakan checkpoint last_api_id (tabel absensi_sync_states)
php artisan absensi:sync
php artisan absensi:sync --all
php artisan absensi:sync --last-id=15000 --all

# Pembersihan akun user tanpa role
php artisan users:clean-norole

# Jalankan queue worker & scheduler di server produksi
php artisan queue:work redis --tries=3
# Cron server (* * * * *):
php artisan schedule:run >> /dev/null 2>&1
```

---

## 8. Sitasi (Citation)

Jika repositori atau arsitektur ini digunakan sebagai rujukan penelitian, silakan sitasi karya ilmiah berikut:

```bibtex
@article{pratama2026ssoiam,
  author  = {Pratama, Diky Wahyu Surya},
  title   = {Design and Implementation of a Cloud-Native Single Sign-On and Identity Access Management (SSO-IAM) Architecture: Centralized Access Governance for Higher Education Ecosystems Integrating Human Resource Management, Rectorate Work Programs, and Institutional Utilities},
  journal = {Master of Information Technology Research, Universitas Teknologi Digital Indonesia (UTDI)},
  year    = {2026},
  url     = {https://github.com/Dikywahyu/iam}
}
```
