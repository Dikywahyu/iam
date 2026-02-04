<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komponen_evaluasi_kelas', function (Blueprint $table) {
            $table->id(); // ID internal

            // ID Utama dari Feeder
            $table->uuid('id_komponen_evaluasi')->unique()->index();

            // Relasi ke tabel kelas_kuliahs
            $table->uuid('id_kelas_kuliah')->index();

            // Detail Evaluasi
            $table->integer('id_jenis_evaluasi'); // Misal: 1=Partisipasi, 4=UAS, dst.
            $table->string('nama', 100); // Contoh: "UAS"
            $table->string('nama_inggris', 100)->nullable();
            $table->integer('nomor_urut')->default(1);
            $table->decimal('bobot_evaluasi', 5, 2); // Disimpan sebagai decimal agar akurat untuk perhitungan

            // Timestamp khusus dari Feeder (string sesuai format JSON Anda)
            $table->string('last_update')->nullable();
            $table->string('tgl_create')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komponen_evaluasi_kelas');
    }
};
