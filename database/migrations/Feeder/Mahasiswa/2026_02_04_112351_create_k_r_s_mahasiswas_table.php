<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('k_r_s_mahasiswas', function (Blueprint $table) {
            $table->id();

            // Relasi Utama (UUID)
            $table->uuid('id_registrasi_mahasiswa')->index();
            $table->string('id_periode', 5)->index(); // Contoh: 20232

            // Data Mahasiswa
            $table->string('nim', 25)->index();
            $table->string('nama_mahasiswa', 150);
            $table->year('angkatan');

            // Data Program Studi
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);

            // Data Mata Kuliah & Kelas
            $table->uuid('id_matkul')->index();
            $table->string('kode_mata_kuliah', 20);
            $table->string('nama_mata_kuliah', 200);
            $table->uuid('id_kelas')->index();
            $table->string('nama_kelas_kuliah', 50);
            $table->decimal('sks_mata_kuliah', 5, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('k_r_s_mahasiswas');
    }
};
