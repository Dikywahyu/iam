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
        Schema::create('feeder_mahasiswa_bimbing_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_aktivitas');
            $table->text('judul')->nullable();
            $table->text('id_bimbing_mahasiswa')->nullable();
            $table->text('id_kategori_kegiatan')->nullable();
            $table->text('nama_kategori_kegiatan')->nullable();
            $table->text('id_dosen')->nullable();
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('pembimbing_ke')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_mahasiswa_bimbing_dosen');
    }
};
