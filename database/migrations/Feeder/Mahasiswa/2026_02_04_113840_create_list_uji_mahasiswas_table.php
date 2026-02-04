<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_uji_mahasiswas', function (Blueprint $table) {
            $table->id();

            // Relasi ke Aktivitas (Modul 8)
            $table->uuid('id_aktivitas')->index();
            $table->text('judul')->nullable();

            // ID Utama Pengujian & Relasi Dosen
            $table->uuid('id_uji')->unique()->index();
            $table->uuid('id_dosen')->index();
            $table->string('nidn', 15)->nullable();
            $table->string('nuptk', 25)->nullable();
            $table->string('nama_dosen', 150);

            // Kategori Kegiatan (PKL, Skripsi, dsb)
            $table->integer('id_kategori_kegiatan');
            $table->text('nama_kategori_kegiatan');

            // Urutan Penguji (Misal: Penguji 1 atau 2)
            $table->string('penguji_ke', 2);

            // Tracking Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_uji_mahasiswas');
    }
};
