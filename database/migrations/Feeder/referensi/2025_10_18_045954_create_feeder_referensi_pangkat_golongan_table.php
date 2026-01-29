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
        Schema::create('feeder_referensi_pangkat_golongan', function (Blueprint $table) {
            $table->id();
            $table->text('id_pangkat_golongan');
            $table->text('kode_golongan')->nullable();
            $table->text('nama_pangkat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_pangkat_golongan');
    }
};
