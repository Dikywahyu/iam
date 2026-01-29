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
        Schema::create('feeder_list_skala_nilai_prodi', function (Blueprint $table) {
            $table->id(); // ID Utama dari sistem (UUID)
            $table->uuid('id_bobot_nilai')->unique();
            $table->uuid('id_prodi')->nullable();
            $table->string('nama_program_studi')->nullable();

            // Detail Nilai
            $table->char('nilai_huruf', 3)->nullable(); // Contoh: A, B+, C
            $table->decimal('nilai_indeks', 4, 2)->nullable(); // Contoh: 4.00, 3.50
            $table->decimal('bobot_nilai_min', 5, 2)->nullable(); // Contoh: 80.01
            $table->decimal('bobot_nilai_maks', 5, 2)->nullable(); // Contoh: 100.00

            // Tanggal dan Status
            $table->text('tgl_create')->nullable();
            $table->text('tanggal_mulai_efektif')->nullable();
            $table->text('tanggal_akhir_efektif')->nullable();
            $table->string('status_sync')->nullable(); // Contoh: sudah sync
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_list_skala_nilai_prodi');
    }
};
