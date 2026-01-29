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
        Schema::create('feeder_riwayat_sertifikasi_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_dosen');
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('nomor_peserta')->nullable();
            $table->text('id_bidang_studi')->nullable();
            $table->text('nama_bidang_studi')->nullable();
            $table->text('id_jenis_sertifikasi')->nullable();
            $table->text('nama_jenis_sertifikasi')->nullable();
            $table->text('tahun_sertifikasi')->nullable();
            $table->text('sk_sertifikasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_sertifikasi_dosen');
    }
};
