<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_perkuliahan_mahasiswas', function (Blueprint $table) {
            $table->id(); // ID internal

            // Relasi Utama (UUID)
            $table->uuid('id_registrasi_mahasiswa')->index();
            $table->uuid('id_mahasiswa')->nullable()->index(); // Opsional, untuk mempermudah join ke data induk
            $table->uuid('id_prodi')->index();

            // Atribut Mahasiswa
            $table->string('nim', 25)->index();
            $table->string('nama_mahasiswa', 150);
            $table->string('nama_program_studi', 100);
            $table->year('angkatan');
            $table->string('id_periode_masuk', 5);

            // Atribut Akademik per Semester
            $table->string('id_semester', 5)->index(); // Contoh: 20211
            $table->string('nama_semester', 50);
            $table->char('id_status_mahasiswa', 1); // Contoh: 'A', 'C', 'N'
            $table->string('nama_status_mahasiswa', 20); // Contoh: Aktif

            // Nilai dan SKS (Menggunakan decimal untuk akurasi perhitungan)
            $table->decimal('ips', 4, 2)->default(0.00);
            $table->decimal('ipk', 4, 2)->default(0.00);
            $table->integer('sks_semester')->default(0);
            $table->integer('sks_total')->default(0);

            // Keuangan & Pembiayaan
            $table->decimal('biaya_kuliah_smt', 15, 2)->default(0);
            $table->string('id_pembiayaan')->nullable();

            // Tracking Feeder
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_perkuliahan_mahasiswas');
    }
};
