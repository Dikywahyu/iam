<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->string('absensis_id')->nullable()->index(); // ID unik dari sistem lama
            $table->string('datauser_id')->nullable()->index(); // ID user / karyawan
            $table->string('koordinat_latitude')->nullable();
            $table->string('koordinat_longitude')->nullable();
            $table->string('koordinat_wilayah')->nullable();
            $table->string('type_absen')->nullable(); // Contoh: IN / OUT
            $table->dateTime('waktu_tap')->nullable();
            $table->string('status_tab')->nullable();
            $table->text('time_line')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};