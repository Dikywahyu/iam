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
        Schema::create('feeder_referensi_periode', function (Blueprint $table) {
            $table->id();
            $table->text('id_prodi');
            $table->text('kode_prodi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('status_prodi')->nullable();
            $table->text('jenjang_pendidikan')->nullable();
            $table->text('periode_pelaporan')->nullable();
            $table->text('tipe_periode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_periode');
    }
};
