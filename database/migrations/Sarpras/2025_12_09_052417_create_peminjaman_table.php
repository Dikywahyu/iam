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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            // Peminjaman menargetkan unit aset spesifik
            $table->foreignId('aset_individual_id')->constrained('aset_individual')->onDelete('cascade');
            $table->foreignId('user_id_peminjam')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali_rencana');
            $table->date('tanggal_kembali_aktual')->nullable();
            $table->string('status', 50)->default('Pengajuan'); // Dipinjam, Dikembalikan, Terlambat

            $table->index('status');
            $table->index('tanggal_kembali_rencana');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
