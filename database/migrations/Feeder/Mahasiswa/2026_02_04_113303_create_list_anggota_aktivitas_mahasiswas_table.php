<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_anggota_aktivitas_mahasiswas', function (Blueprint $table) {
            $table->id();

            // Relasi ke Aktivitas (Modul 8)
            $table->uuid('id_aktivitas')->index();
            $table->text('judul')->nullable(); // Membantu identifikasi cepat bimbingan

            // Relasi ke Mahasiswa (Modul Induk & Modul 6)
            $table->uuid('id_anggota')->unique()->index();
            $table->uuid('id_registrasi_mahasiswa')->index();
            $table->string('nim', 25)->index();
            $table->string('nama_mahasiswa', 150);

            // Peran dalam Aktivitas
            $table->string('jenis_peran', 5); // Contoh: "3"
            $table->string('nama_jenis_peran', 50); // Contoh: "Personal"

            // Tracking Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_anggota_aktivitas_mahasiswas');
    }
};
