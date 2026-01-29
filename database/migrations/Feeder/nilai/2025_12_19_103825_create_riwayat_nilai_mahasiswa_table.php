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
        Schema::create('feeder_riwayat_nilai_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_registrasi_mahasiswa')->nullable();
            $table->string('nim', 20)->nullable();
            $table->string('nama_mahasiswa')->nullable();
            $table->year('angkatan')->nullable();

            // Identitas Prodi & Periode
            $table->uuid('id_prodi')->nullable();
            $table->string('nama_program_studi')->nullable();
            $table->string('id_periode', 5)->nullable();

            // Identitas Mata Kuliah & Kelas
            $table->uuid('id_matkul')->nullable();
            $table->string('nama_mata_kuliah')->nullable();
            $table->uuid('id_kelas')->nullable();
            $table->string('nama_kelas_kuliah')->nullable();
            $table->decimal('sks_mata_kuliah', 4, 2)->nullable();

            // Detail Nilai Akhir (Banyak yang nullable berdasarkan data JSON)
            $table->decimal('nilai_angka', 8, 4)->nullable();
            $table->char('nilai_huruf', 3)->nullable();
            $table->decimal('nilai_indeks', 4, 2)->nullable();

            // Status Sinkronisasi
            $table->string('status_sync');

            $table->timestamps();

            // Indexing untuk pencarian cepat transkrip mahasiswa
            $table->index(['nim', 'id_periode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_nilai_mahasiswa');
    }
};
