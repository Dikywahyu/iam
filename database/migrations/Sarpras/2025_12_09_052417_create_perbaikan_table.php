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
        Schema::create('perbaikan', function (Blueprint $table) {
            $table->id();
            // Perbaikan menargetkan unit aset spesifik
            $table->foreignId('aset_individual_id')->constrained('aset_individual')->onDelete('cascade');
            $table->foreignId('user_id_pelapor')->constrained('users')->onDelete('cascade');
            $table->text('deskripsi_kerusakan');
            $table->date('tanggal_permintaan');
            $table->date('tanggal_selesai')->nullable();
            $table->decimal('biaya', 15, 2)->default(0);
            $table->string('status', 50)->default('Pengajuan'); // Baru, Diproses, Selesai

            $table->index('status');
            $table->index('tanggal_permintaan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikan');
    }
};
