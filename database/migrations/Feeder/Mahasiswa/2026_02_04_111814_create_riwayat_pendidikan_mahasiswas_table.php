<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pendidikan_mahasiswas', function (Blueprint $table) {
            $table->id();

            // ID Utama & Relasi (UUID)
            $table->uuid('id_registrasi_mahasiswa')->unique()->index();
            $table->uuid('id_mahasiswa')->index();
            $table->string('nim', 25)->index();
            $table->string('nama_mahasiswa', 150);

            // Pendaftaran & Jalur Masuk
            $table->string('id_jenis_daftar', 5);
            $table->string('nama_jenis_daftar', 50);
            $table->string('id_jalur_daftar', 5)->nullable();
            $table->string('id_periode_masuk', 5)->index();
            $table->string('nama_periode_masuk', 50);

            // Institusi & Prodi (Termasuk ITICM/CWCU)
            $table->uuid('id_perguruan_tinggi')->nullable();
            $table->string('nama_perguruan_tinggi', 150)->nullable();
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);

            // Data Asal (Untuk Mahasiswa Pindahan/Transfer)
            $table->decimal('sks_diakui', 5, 2)->nullable();
            $table->uuid('id_perguruan_tinggi_asal')->nullable();
            $table->string('nama_perguruan_tinggi_asal', 150)->nullable();
            $table->uuid('id_prodi_asal')->nullable();
            $table->string('nama_program_studi_asal', 150)->nullable();

            // Data Pribadi & Administrasi
            $table->char('jenis_kelamin', 1);
            $table->string('tanggal_daftar', 12)->nullable();
            $table->string('nama_ibu_kandung', 150)->nullable();

            // Pembiayaan (Relevan dengan tracking beasiswa)
            $table->string('id_pembiayaan', 5)->nullable();
            $table->string('nama_pembiayaan_awal', 100)->nullable();
            $table->decimal('biaya_masuk', 15, 2)->default(0)->nullable();

            // Keluar / Lulus
            $table->string('id_jenis_keluar', 5)->nullable();
            $table->string('id_periode_keluar', 5)->nullable();
            $table->string('tanggal_keluar', 12)->nullable();
            $table->text('keterangan_keluar')->nullable();

            // Metadata
            $table->string('last_update', 12)->nullable();
            $table->string('tgl_create', 12)->nullable();
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pendidikan_mahasiswas');
    }
};
