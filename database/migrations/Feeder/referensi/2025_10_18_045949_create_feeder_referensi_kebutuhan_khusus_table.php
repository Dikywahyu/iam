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
        Schema::create('feeder_referensi_kebutuhan_khusus', function (Blueprint $table) {
            $table->id();
            $table->text('id_kebutuhan_khusus')->unique();
            $table->text('nama_kebutuhan_khusus')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_kebutuhan_khusus');
    }
};
