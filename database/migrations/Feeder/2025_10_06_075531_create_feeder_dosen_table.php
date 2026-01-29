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
        Schema::create('feeder_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_dosen')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('nidn')->nullable();
            $table->text('nip')->nullable();
            $table->text('jenis_kelamin')->nullable();
            $table->text('id_agama')->nullable();
            $table->text('nama_agama')->nullable();
            $table->text('tanggal_lahir')->nullable();
            $table->text('id_status_aktif')->nullable();
            $table->text('nama_status_aktif')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_dosen');
    }
};
