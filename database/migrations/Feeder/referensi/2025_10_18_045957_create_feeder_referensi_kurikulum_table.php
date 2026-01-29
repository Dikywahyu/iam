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
        Schema::create('feeder_referensi_kurikulum', function (Blueprint $table) {
            $table->id();
            $table->text('id_kurikulum');
            $table->text('nama_kurikulum')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('id_semester')->nullable();
            $table->text('semester_mulai_berlaku')->nullable();
            $table->text('jumlah_sks_lulus')->nullable();
            $table->text('jumlah_sks_wajib')->nullable();
            $table->text('jumlah_sks_pilihan')->nullable();
            $table->text('jumlah_sks_mata_kuliah_wajib')->nullable();
            $table->text('jumlah_sks_mata_kuliah_pilihan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_kurikulum');
    }
};
