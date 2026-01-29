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
        Schema::create('feeder_referensi_semester', function (Blueprint $table) {
            $table->id();
            $table->text('id_semester');
            $table->text('id_tahun_ajaran')->nullable();
            $table->text('nama_semester')->nullable();
            $table->text('semester')->nullable();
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
        Schema::dropIfExists('feeder_referensi_semester');
    }
};
