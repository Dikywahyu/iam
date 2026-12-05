<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerja_penanggung_jawab', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel unit_kerjas
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->onDelete('cascade');
            // Menghubungkan ke tabel users (atau tabel karyawan jika merujuk ke user sistem)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_kerja_penanggung_jawab');
    }
};