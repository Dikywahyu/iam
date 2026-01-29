<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('feeder_referensi_allprodi', function (Blueprint $table) {
            $table->id();
            $table->text('id_perguruan_tinggi');
            $table->text('kode_perguruan_tinggi')->nullable();
            $table->text('nama_perguruan_tinggi')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('kode_program_studi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('status')->nullable();
            $table->text('id_jenjang_pendidikan')->nullable();
            $table->text('nama_jenjang_pendidikan')->nullable();
            $table->timestamps();

            $table->unique(
                ['id_perguruan_tinggi', 'id_jenjang_pendidikan', 'id_prodi'],
                'unique_prodi_key' // Nama indeks (opsional)
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_allprodi');
    }
};
