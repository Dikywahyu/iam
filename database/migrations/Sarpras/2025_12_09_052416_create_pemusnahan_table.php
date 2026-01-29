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
        Schema::create('pemusnahan', function (Blueprint $table) {
            $table->id();
            // Pemusnahan menargetkan unit aset spesifik
            $table->foreignId('aset_individual_id')->constrained('aset_individual')->onDelete('cascade');
            $table->date('tanggal_pemusnahan');
            $table->text('alasan');
            $table->string('dokumen_pendukung')->nullable();
            $table->string('status_pemusnahan', 50)->default('Pengajuan');

            $table->index('tanggal_pemusnahan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemusnahan');
    }
};
