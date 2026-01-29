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
        Schema::create('feeder_aktivitas_mengajar_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_registrasi_dosen');
            $table->text('id_dosen')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('id_periode')->nullable();
            $table->text('nama_periode')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('id_matkul')->nullable();
            $table->text('nama_mata_kuliah')->nullable();
            $table->text('id_kelas')->nullable();
            $table->text('nama_kelas_kuliah')->nullable();
            $table->text('rencana_minggu_pertemuan')->nullable();
            $table->text('realisasi_minggu_pertemuan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_aktivitas_mengajar_dosen');
    }
};
