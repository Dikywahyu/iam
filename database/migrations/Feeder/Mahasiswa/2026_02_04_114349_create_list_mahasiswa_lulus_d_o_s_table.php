<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_mahasiswa_lulus_d_o_s', function (Blueprint $table) {
            $table->id();

            // Identitas & Relasi Utama (UUID)
            $table->uuid('id_registrasi_mahasiswa')->unique()->index();
            $table->uuid('id_mahasiswa')->index();
            $table->uuid('id_perguruan_tinggi')->nullable();
            $table->uuid('id_prodi')->index();

            // Data Akademik Mahasiswa
            $table->string('nim', 25)->index();
            $table->string('nama_mahasiswa', 150);
            $table->string('nama_program_studi', 100);
            $table->year('angkatan');

            // Legalitas Kelulusan / Keluar
            $table->string('id_jenis_keluar', 5)->index(); // 1 = Lulus
            $table->string('nama_jenis_keluar', 50);
            $table->string('tanggal_keluar', 12)->nullable();
            $table->string('id_periode_keluar', 5)->index(); // Contoh: 20242
            $table->string('no_seri_ijazah', 100)->nullable();
            $table->string('sk_yudisium', 100)->nullable();
            $table->string('tgl_sk_yudisium', 12)->nullable();
            $table->text('keterangan')->nullable(); // Sering digunakan untuk nomor internal ijazah

            // Nilai Akhir
            $table->double('ipk', 15, 14)->nullable(); // Menampung presisi tinggi seperti 3.04999...

            // Data Pendaftaran & Jalur
            $table->string('id_jns_daftar', 5)->nullable();
            $table->string('id_jalur_masuk', 5)->nullable();
            $table->string('id_pembiayaan', 5)->nullable(); // Relevan dengan pemantauan beasiswa

            // Tracking Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_mahasiswa_lulus_d_o_s');
    }
};
