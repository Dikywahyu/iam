<p align="center">
  <a href="https://github.com/Dikywahyu/iam" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
  </a>
</p>

<h1 align="center">IAM - Integrated Academic Management</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red?style=for-the-badge&logo=laravel" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php" alt="PHP Version">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
  <img src="https://img.shields.io/badge/Status-Development-orange?style=for-the-badge" alt="Status">
</p>

---

## 📌 Tentang Proyek

**IAM (Integrated Academic Management)** adalah platform manajemen kampus terpadu yang dirancang khusus untuk memfasilitasi kebutuhan administrasi akademik di **CWCU**. Dibangun dengan **Laravel 11**, sistem ini mengedepankan skalabilitas dan keamanan data melalui integrasi Google OAuth serta manajemen hak akses (RBAC) yang presisi.

### 🌟 Fitur Utama
*   **SSO Google Auth**: Autentikasi satu pintu menggunakan akun Google.
*   **RBAC (Role-Based Access Control)**: Manajemen peran tingkat lanjut (Super Admin, Rektor, Dosen, Mahasiswa) menggunakan Spatie.
*   **Credential Encryption**: Penyimpanan kredensial yang aman menggunakan enkripsi untuk kompatibilitas sistem lama.
*   **Smart Seeder**: Pengisian otomatis data peran dan izin operasional akademik.
*   **Custom Profile Management**: Pengelolaan foto profil dan biodata terintegrasi[cite: 2].
*   **Feeder System**: Modul integrasi data akademik[cite: 4].

---

## 🛠️ Persyaratan Sistem

- **PHP** ≥ 8.2
- **Composer**
- **Node.js & NPM**
- **MariaDB** atau **MySQL**

---

## 🚀 Instalasi Cepat

1.  **Clone Repositori**
    ```bash
    git clone [https://github.com/Dikywahyu/iam.git](https://github.com/Dikywahyu/iam.git)
    cd iam
    ```

2.  **Instal Dependency**
    ```bash
    composer install
    npm install && npm run dev
    ```

3.  **Pengaturan Environment**
    Salin `.env.example` menjadi `.env` dan lengkapi kredensial berikut:
    ```env
    APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)
    DB_DATABASE=laravel_integrated_iam
    
    GOOGLE_CLIENT_ID=676441519821-...
    GOOGLE_CLIENT_SECRET=GOCSPX-...
    GOOGLE_REDIRECT_URI=[http://127.0.0.1:8000/auth/google/callback](http://127.0.0.1:8000/auth/google/callback)
    ```

4.  **Database & Security Key**
    ```bash
    php artisan key:generate
    php artisan migrate:fresh --seed
    ```

5.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```

---

## 🔐 Konfigurasi Google Cloud Console

Agar fitur login Google berjalan lancar, pastikan Anda telah mengatur hal berikut di [Google Console](https://console.cloud.google.com/):
*   **Authorized JavaScript origins**: `http://127.0.0.1:8000`
*   **Authorized redirect URIs**: `http://127.0.0.1:8000/auth/google/callback`
*   **OAuth Consent Screen**: Tambahkan email Anda ke daftar **Test Users** (jika status aplikasi masih Testing).

---

## 📂 Struktur Penting

*   `app/Http/Controllers/AuthController.php` - Logika utama login & Google OAuth.
*   `database/seeders/RolePermissionSeeder.php` - Konfigurasi hak akses sistem.
*   `routes/web.php` - Definisi rute manajemen user dan operasional.

---

## ✒️ Author

- **Diky Wahyu Surya Pratama S.Kom**
- GitHub: [@Dikywahyu](https://github.com/Dikywahyu)

---

<p align="center">
  Dibuat dengan ❤️ untuk sistem akademik yang lebih baik.
</p>