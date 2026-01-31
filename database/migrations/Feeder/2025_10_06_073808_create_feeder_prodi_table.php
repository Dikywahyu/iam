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
        Schema::create('feeder_prodi', function (Blueprint $table) {
            $table->id();
            $table->string('id_prodi')->unique();
            $table->text('kode_program_studi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('status')->nullable();
            $table->text('id_jenjang_pendidikan')->nullable();
            $table->text('nama_jenjang_pendidikan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_prodi');
    }
};
