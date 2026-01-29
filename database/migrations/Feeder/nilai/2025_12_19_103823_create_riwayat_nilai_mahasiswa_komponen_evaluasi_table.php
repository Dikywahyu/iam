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
        Schema::create('feeder_riwayat_nilai_mahasiswa_komponen_evaluasi', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_registrasi_mahasiswa')->nullable();
            $table->string('nim', 20)->nullable();
            $table->string('nama_mahasiswa')->nullable();
            $table->year('angkatan')->nullable();

            // Identitas Akademik (Prodi & Periode)
            $table->uuid('id_prodi')->nullable();
            $table->string('nama_program_studi')->nullable();
            $table->string('id_periode', 5)->nullable(); // Contoh: 20242

            // Identitas Mata Kuliah & Kelas
            $table->uuid('id_matkul')->nullable();
            $table->string('nama_mata_kuliah')->nullable();
            $table->decimal('sks_mata_kuliah', 4, 2)->nullable();
            $table->uuid('id_kelas')->nullable();
            $table->string('nama_kelas_kuliah')->nullable();

            // Detail Komponen Evaluasi & Nilai
            $table->uuid('id_komponen_evaluasi')->nullable();
            $table->integer('id_jns_eval')->nullable(); // Contoh: 4
            $table->string('nama')->nullable(); // Nama Komponen, contoh: UAS
            $table->string('nama_inggris')->nullable();
            $table->integer('urutan')->nullable();
            $table->decimal('bobot', 5, 4)->nullable(); // Contoh: 1.0000
            $table->decimal('nilai_komp_eval', 8, 4)->nullable(); // Contoh: 85.0000

            // Status
            $table->string('status_sync');

            $table->timestamps();

            // Indexing untuk mempercepat query pencarian nilai per mahasiswa/kelas
            $table->index(['id_registrasi_mahasiswa', 'id_kelas'], 'idx_mhs_kelas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_nilai_mahasiswa_komponen_evaluasi');
    }
};
