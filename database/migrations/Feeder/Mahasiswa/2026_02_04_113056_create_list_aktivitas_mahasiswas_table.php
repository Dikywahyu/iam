<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_aktivitas_mahasiswas', function (Blueprint $table) {
            $table->id();

            // ID Utama & Relasi (UUID)
            $table->uuid('id_aktivitas')->unique()->index();
            $table->uuid('id_prodi')->index();
            $table->string('nama_prodi', 100);

            // Jenis Aktivitas (Relasi ke modul ke-7 sebelumnya)
            $table->string('id_jenis_aktivitas', 5)->index();
            $table->string('nama_jenis_aktivitas', 100);

            // Semester & Judul
            $table->string('id_semester', 5)->index();
            $table->string('nama_semester', 50);
            $table->text('judul');
            $table->text('keterangan')->nullable();
            $table->string('lokasi', 150)->nullable();

            // Data SK & Legalitas
            $table->string('sk_tugas', 100)->nullable();
            $table->string('tanggal_sk_tugas', 12)->nullable();
            $table->string('tanggal_mulai', 12)->nullable();
            $table->string('tanggal_selesai', 12)->nullable();

            // MBKM & Jenis Anggota
            $table->boolean('program_mbkm')->default(false);
            $table->string('nama_program_mbkm', 50)->nullable();
            $table->integer('jenis_anggota')->default(0); // 0 = Personal
            $table->string('nama_jenis_anggota', 50)->nullable();
            $table->boolean('untuk_kampus_merdeka')->default(false);

            // Metadata
            $table->string('asal_data', 5)->nullable();
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_aktivitas_mahasiswas');
    }
};
