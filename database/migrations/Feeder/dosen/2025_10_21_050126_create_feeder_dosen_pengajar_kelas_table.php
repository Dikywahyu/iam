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
        Schema::create('feeder_dosen_pengajar_kelas', function (Blueprint $table) {
            $table->id();
            $table->text('id_aktivitas_mengajar');
            $table->text('id_registrasi_dosen')->nullable();
            $table->text('id_dosen')->nullable();
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('id_kelas_kuliah')->nullable();
            $table->text('nama_kelas_kuliah')->nullable();
            $table->text('id_substansi')->nullable();
            $table->text('sks_substansi_total')->nullable();
            $table->text('rencana_minggu_pertemuan')->nullable();
            $table->text('realisasi_minggu_pertemuan')->nullable();
            $table->text('id_jenis_evaluasi')->nullable();
            $table->text('nama_jenis_evaluasi')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('id_semester')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_dosen_pengajar_kelas');
    }
};
