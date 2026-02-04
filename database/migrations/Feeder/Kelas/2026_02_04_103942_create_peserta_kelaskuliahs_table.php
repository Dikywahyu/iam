<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_kelas_kuliahs', function (Blueprint $table) {
            $table->id(); // Primary Key Lokal

            // ID Relasi (UUID sesuai format JSON)
            $table->uuid('id_kelas_kuliah')->index();
            $table->string('nama_kelas_kuliah', 50)->nullable();
            $table->uuid('id_registrasi_mahasiswa')->index();
            $table->uuid('id_mahasiswa')->index();

            // Detail Mahasiswa
            $table->string('nim', 20)->index();
            $table->string('nama_mahasiswa', 150);

            // Detail Mata Kuliah
            $table->uuid('id_matkul')->index();
            $table->string('kode_mata_kuliah', 20);
            $table->string('nama_mata_kuliah', 200);

            // Detail Program Studi & Akademik
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);
            $table->year('angkatan');

            // Status Feeder
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_kelas_kuliahs');
    }
};
