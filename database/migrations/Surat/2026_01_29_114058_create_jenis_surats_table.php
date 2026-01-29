<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_surat'); // Contoh: Surat Pengantar PKL
            $table->string('kode_surat'); // Contoh: SP-PKL
            $table->string('format_nomor_surat'); // Contoh: {no}/UN32/KM/{year}
            /* Kolom fields disimpan dalam JSON. 
            Contoh isi: ["nama_perusahaan", "alamat_perusahaan", "tanggal_mulai"]
            */
            $table->json('fields')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surats');
    }
};
