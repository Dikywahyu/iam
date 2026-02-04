<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_bimbing_mahasiswas', function (Blueprint $table) {
            $table->id();

            // Relasi ke Aktivitas (Modul 8)
            $table->uuid('id_aktivitas')->index();
            $table->text('judul')->nullable();

            // ID Utama Bimbingan & Relasi Dosen
            $table->uuid('id_bimbing_mahasiswa')->unique()->index();
            $table->uuid('id_dosen')->index();
            $table->string('nidn', 15)->nullable();
            $table->string('nuptk', 25)->nullable();
            $table->string('nama_dosen', 150);

            // Kategori Kegiatan (PKL, KKN, Magang, dsb)
            $table->integer('id_kategori_kegiatan');
            $table->text('nama_kategori_kegiatan');

            // Urutan Pembimbing (Misal: Pembimbing 1 atau 2)
            $table->string('pembimbing_ke', 2);

            // Tracking Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_bimbing_mahasiswas');
    }
};
