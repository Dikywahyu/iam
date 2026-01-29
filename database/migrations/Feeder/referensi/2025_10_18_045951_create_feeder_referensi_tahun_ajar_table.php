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
        Schema::create('feeder_referensi_tahun_ajar', function (Blueprint $table) {
            $table->id();
            $table->text('id_tahun_ajaran');
            $table->text('nama_tahun_ajaran')->nullable();
            $table->text('a_periode_aktif')->nullable();
            $table->text('tanggal_mulai')->nullable();
            $table->text('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_tahun_ajar');
    }
};
