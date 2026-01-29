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
        Schema::create('feeder_referensi_jenis_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->text('id_jenis_daftar');
            $table->text('nama_jenis_daftar')->nullable();
            $table->text('untuk_daftar_sekolah')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_jenis_pendaftaran');
    }
};
