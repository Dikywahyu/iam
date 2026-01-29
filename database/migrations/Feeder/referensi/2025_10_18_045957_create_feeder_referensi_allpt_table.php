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
        Schema::create('feeder_referensi_allpt', function (Blueprint $table) {
            $table->id();
            $table->text('id_perguruan_tinggi')->unique();
            $table->text('kode_perguruan_tinggi')->nullable();
            $table->text('nama_perguruan_tinggi')->nullable();
            $table->text('nama_singkat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_allpt');
    }
};
