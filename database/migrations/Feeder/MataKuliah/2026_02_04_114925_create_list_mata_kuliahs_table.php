<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_mata_kuliahs', function (Blueprint $table) {
            $table->id();

            // Identitas Utama (UUID)
            $table->uuid('id_matkul')->unique()->index();
            $table->string('kode_mata_kuliah', 20)->index();
            $table->string('nama_mata_kuliah', 200);

            // Relasi Prodi & Jenjang
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);
            $table->string('id_jenj_didik', 5);

            // Detail Beban SKS (Penting untuk perhitungan beban dosen & mhs)
            $table->decimal('sks_mata_kuliah', 5, 2);
            $table->decimal('sks_tatap_muka', 5, 2)->default(0);
            $table->decimal('sks_praktek', 5, 2)->default(0);
            $table->decimal('sks_praktek_lapangan', 5, 2)->default(0);
            $table->decimal('sks_simulasi', 5, 2)->default(0);

            // Karakteristik Mata Kuliah
            $table->string('id_jenis_mata_kuliah', 2)->nullable(); // Contoh: "A" (Wajib)
            $table->string('nama_jenis_mata_kuliah', 50)->nullable();
            $table->string('id_kelompok_mata_kuliah')->nullable();
            $table->text('metode_kuliah')->nullable();

            // Masa Berlaku
            $table->string('tanggal_mulai_efektif', 12)->nullable();
            $table->string('tanggal_selesai_efektif', 12)->nullable();

            // Metadata & Sync
            $table->string('tgl_create')->nullable();
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_mata_kuliahs');
    }
};
