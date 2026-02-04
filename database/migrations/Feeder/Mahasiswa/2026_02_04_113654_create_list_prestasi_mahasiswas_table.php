<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_prestasi_mahasiswas', function (Blueprint $table) {
            $table->id();

            // ID Utama & Relasi (UUID)
            $table->uuid('id_prestasi')->unique()->index();
            $table->uuid('id_mahasiswa')->index();
            $table->string('nama_mahasiswa', 150);

            // Jenis & Tingkat Prestasi
            $table->integer('id_jenis_prestasi'); // Misal: 3 (Olahraga)
            $table->string('nama_jenis_prestasi', 50);
            $table->integer('id_tingkat_prestasi'); // Misal: 6 (Internasional)
            $table->string('nama_tingkat_prestasi', 50);

            // Detail Prestasi
            $table->string('nama_prestasi', 255);
            $table->year('tahun_prestasi');
            $table->string('penyelenggara', 150);
            $table->integer('peringkat')->nullable();

            // Relasi Opsional ke Aktivitas (Jika prestasi berasal dari kegiatan tertentu)
            $table->uuid('id_aktivitas')->nullable()->index();

            // Tracking Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_prestasi_mahasiswas');
    }
};
