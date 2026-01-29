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
        Schema::create('feeder_riwayat_penelitian_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_dosen');
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('id_penelitian')->nullable();
            $table->text('judul_penelitian')->nullable();
            $table->text('id_kelompok_bidang')->nullable();
            $table->text('kode_kelompok_bidang')->nullable();
            $table->text('nama_kelompok_bidang')->nullable();
            $table->text('id_lembaga_iptek')->nullable();
            $table->text('nama_lembaga_iptek')->nullable();
            $table->text('tahun_kegiatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_penelitian_dosen');
    }
};
