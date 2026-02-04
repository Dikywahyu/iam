<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_aktivitas_mahasiswas', function (Blueprint $table) {
            $table->id();

            // ID dari Feeder biasanya berupa string angka pendek
            $table->string('id_jenis_aktivitas_mahasiswa', 5)->unique()->index();
            $table->string('nama_jenis_aktivitas_mahasiswa', 100);

            // Indikator Kampus Merdeka (0 atau 1)
            $table->boolean('untuk_kampus_merdeka')->default(false);

            // Metadata tambahan jika ada
            $table->string('jenis_aktivitas_mahasiswa')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_aktivitas_mahasiswas');
    }
};
