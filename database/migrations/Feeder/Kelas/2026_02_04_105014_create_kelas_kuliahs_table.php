<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_kuliahs', function (Blueprint $table) {
            $table->id(); // Primary Key Lokal

            // ID Utama dari Feeder (UUID)
            $table->uuid('id_kelas_kuliah')->unique()->index();

            // Detail Program Studi
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);

            // Detail Semester
            $table->string('id_semester', 5)->index(); // Contoh: 20251
            $table->string('nama_semester', 50);

            // Detail Mata Kuliah
            $table->uuid('id_matkul')->index();
            $table->string('kode_mata_kuliah', 50);
            $table->string('nama_mata_kuliah', 200);
            $table->string('nama_kelas_kuliah', 50);
            $table->decimal('sks', 5, 2)->default(0.00);

            // Detail Dosen (Bisa Null berdasarkan data JSON Anda)
            $table->uuid('id_dosen')->nullable()->index();
            $table->string('nama_dosen', 150)->nullable();

            // Statistik & Pengaturan
            $table->integer('jumlah_mahasiswa')->default(0);
            $table->integer('kapasitas')->default(0);
            $table->date('tanggal_tutup_daftar')->nullable();
            $table->boolean('apa_untuk_pditt')->default(false); // 0 atau 1

            // Status Sync (Tambahan untuk mempermudah tracking)
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_kuliahs');
    }
};
