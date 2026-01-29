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
        Schema::create('feeder_referensi_jenis_keluar', function (Blueprint $table) {
            $table->id();
            $table->text('id_jenis_keluar');
            $table->text('jenis_keluar')->nullable();
            $table->text('apa_mahasiswa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_jenis_keluar');
    }
};
