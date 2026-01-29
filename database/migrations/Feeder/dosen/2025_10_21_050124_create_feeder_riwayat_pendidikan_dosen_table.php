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
        Schema::create('feeder_riwayat_pendidikan_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_dosen');
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('id_bidang_studi')->nullable();
            $table->text('nama_bidang_studi')->nullable();
            $table->text('id_jenjang_pendidikan')->nullable();
            $table->text('nama_jenjang_pendidikan')->nullable();
            $table->text('id_gelar_akademik')->nullable();
            $table->text('nama_gelar_akademik')->nullable();
            $table->text('id_perguruan_tinggi')->nullable();
            $table->text('nama_perguruan_tinggi')->nullable();
            $table->text('fakultas')->nullable();
            $table->text('tahun_lulus')->nullable();
            $table->text('sks_lulus')->nullable();
            $table->text('ipk')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_pendidikan_dosen');
    }
};
