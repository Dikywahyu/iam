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
        Schema::create('feeder_riwayat_fungsional_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_dosen');
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('id_jabatan_fungsional')->nullable();
            $table->text('nama_jabatan_fungsional')->nullable();
            $table->text('sk_jabatan_fungsional')->nullable();
            $table->text('mulai_sk_jabatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_riwayat_fungsional_dosen');
    }
};
