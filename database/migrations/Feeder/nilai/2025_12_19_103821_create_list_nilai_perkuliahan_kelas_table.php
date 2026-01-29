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
        Schema::create('feeder_list_nilai_perkuliahan_kelas', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_kelas_kuliah')->unique();
            $table->uuid('id_matkul')->nullable();
            $table->string('kode_mata_kuliah')->nullable();
            $table->string('nama_mata_kuliah')->nullable();
            $table->string('nama_kelas_kuliah')->nullable();

            // Statistik Mahasiswa
            $table->integer('jumlah_mahasiswa_krs')->default(0);
            $table->integer('jumlah_mahasiswa_dapat_nilai')->default(0);

            // Detail SKS (Breakdown)
            $table->decimal('sks_mata_kuliah', 4, 2)->nullable();
            $table->decimal('sks_tm', 4, 2)->comment('SKS Tatap Muka')->nullable();
            $table->decimal('sks_prak', 4, 2)->comment('SKS Praktikum')->nullable();
            $table->decimal('sks_prak_lap', 4, 2)->comment('SKS Praktik Lapangan')->nullable();
            $table->decimal('sks_sim', 4, 2)->comment('SKS Simulasi')->nullable();

            // PDITT & Kerjasama (Nullable karena banyak data null)
            $table->boolean('a_selenggara_pditt')->default(false);
            $table->boolean('a_pengguna_pditt')->default(false);
            $table->integer('kuota_pditt')->default(0);
            $table->uuid('id_mou')->nullable();
            $table->uuid('id_kls_pditt')->nullable();

            // Informasi Akademik & Prodi
            $table->uuid('id_sms')->comment('ID Program Studi / SMS')->nullable();
            $table->string('nama_prodi')->nullable();
            $table->string('id_smt', 5)->comment('ID Semester')->nullable();
            $table->string('nm_smt')->comment('Nama Semester')->nullable();

            // Tanggal & Status
            $table->string('tgl_create')->nullable(); // Sesuai format string 11-07-2025
            $table->date('tgl_mulai_koas')->nullable();
            $table->date('tgl_selesai_koas')->nullable();
            $table->string('lingkup_kelas')->nullable();
            $table->string('mode_kuliah')->nullable();
            $table->string('status_sync')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_list_nilai_perkuliahan_kelas');
    }
};
