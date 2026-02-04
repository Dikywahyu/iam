<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transkrip_mahasiswas', function (Blueprint $table) {
            $table->id();

            // Relasi Utama (UUID)
            $table->uuid('id_registrasi_mahasiswa')->index();
            $table->uuid('id_matkul')->index();
            $table->uuid('id_kelas_kuliah')->nullable()->index();

            // Sumber Nilai (Bisa dari Transfer atau Konversi Aktivitas)
            $table->uuid('id_nilai_transfer')->nullable();
            $table->uuid('id_konversi_aktivitas')->nullable();

            // Detail Akademik
            $table->integer('smt_diambil'); // Semester diambil (1, 2, dst)
            $table->string('kode_mata_kuliah', 20);
            $table->string('nama_mata_kuliah', 200);
            $table->decimal('sks_mata_kuliah', 5, 2);

            // Perolehan Nilai
            $table->decimal('nilai_angka', 8, 4); // Format: 81.0000
            $table->string('nilai_huruf', 3);     // Contoh: AB, A, B+
            $table->decimal('nilai_indeks', 4, 2); // Contoh: 3.50

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transkrip_mahasiswas');
    }
};
