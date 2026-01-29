<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('feeder_detail_nilai_perkuliahan_kelas', function (Blueprint $table) {
            $table->id(); // Informasi Program Studi
            $table->uuid('id_prodi')->nullable();
            $table->string('nama_program_studi')->nullable();
            $table->string('id_semester', 5)->nullable();
            $table->string('nama_semester')->nullable();
            $table->uuid('id_matkul')->nullable();
            $table->string('kode_mata_kuliah')->nullable();
            $table->string('nama_mata_kuliah')->nullable();
            $table->decimal('sks_mata_kuliah', 4, 2)->nullable();
            $table->uuid('id_kelas_kuliah')->nullable();
            $table->string('nama_kelas_kuliah')->nullable();
            $table->uuid('id_registrasi_mahasiswa')->nullable();
            $table->uuid('id_mahasiswa')->nullable();
            $table->string('nim', 20)->nullable();
            $table->string('nama_mahasiswa')->nullable();
            $table->string('jurusan')->nullable();
            $table->year('angkatan')->nullable();
            $table->decimal('nilai_angka', 8, 4)->nullable();
            $table->decimal('nilai_indeks', 3, 2)->nullable();
            $table->char('nilai_huruf', 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_detail_nilai_perkuliahan_kelas');
    }
};
