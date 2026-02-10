<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matkul_kurikulums', function (Blueprint $table) {
            $table->id();

            // Relasi Kurikulum & Prodi
            $table->uuid('id_kurikulum')->index();
            $table->string('nama_kurikulum', 150);
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);

            // Relasi Mata Kuliah (Modul 15)
            $table->uuid('id_matkul')->index();
            $table->string('kode_mata_kuliah', 20);
            $table->string('nama_mata_kuliah', 200);

            // Penempatan Semester
            $table->integer('semester'); // Semester paket (misal: 4)
            $table->string('id_semester', 5)->index(); // Semester mulai berlaku
            $table->string('semester_mulai_berlaku', 50);

            // Detail Beban SKS Kurikulum
            $table->decimal('sks_mata_kuliah', 5, 2);
            $table->decimal('sks_tatap_muka', 5, 2)->default(0)->nullable();
            $table->decimal('sks_praktek', 5, 2)->default(0);
            $table->decimal('sks_praktek_lapangan', 5, 2)->default(0);
            $table->decimal('sks_simulasi', 5, 2)->default(0);

            // Aturan Akademik
            $table->boolean('apakah_wajib')->default(true);

            // Metadata & Sync
            $table->string('tgl_create')->nullable();
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matkul_kurikulums');
    }
};
