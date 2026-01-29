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
        Schema::create('feeder_bimbingan_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_kategori_kegiatan');
            $table->text('id_bimbing_mahasiswa')->nullable();
            $table->text('id_aktivitas')->nullable();
            $table->text('id_registrasi_mahasiswa')->nullable();
            $table->text('nama_mahasiswa')->nullable();
            $table->text('nim')->nullable();
            $table->text('id_dosen')->nullable();
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('pembimbing_ke')->nullable();
            $table->text('jenis_aktivitas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_bimbingan_dosen');
    }
};
