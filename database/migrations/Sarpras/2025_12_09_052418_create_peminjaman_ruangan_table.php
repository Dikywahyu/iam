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
        Schema::create('peminjaman_ruangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruangan_id')->constrained('ruangan')->onDelete('cascade');
            $table->foreignId('user_id_peminjam')->constrained('users')->onDelete('cascade');
            $table->string('tujuan');
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai');
            $table->string('status_persetujuan', 50)->default('Menunggu Persetujuan');

            $table->index('status_persetujuan');

            // SOLUSI: Tentukan nama index yang lebih pendek
            // Nama yang disarankan: 'ruangan_jadwal' atau 'ruangan_idx'
            $table->index(['ruangan_id', 'tanggal_mulai', 'tanggal_selesai'], 'ruangan_jadwal');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_ruangan');
    }
};
