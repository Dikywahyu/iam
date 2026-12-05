<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_fungsional', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // Contoh: AA, L, LK, GB
            $table->string('nama'); // Contoh: Asisten Ahli, Lektor, dll.
            $table->integer('angka_kredit')->default(0);
            $table->timestamps();
        });
        
        Schema::create('karyawan_jabatan_fungsional', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->foreignId('jabatan_fungsional_id')->constrained('jabatan_fungsional')->onDelete('cascade');
            $table->string('nomor_sk')->nullable();
            $table->date('tmt_jabatan')->nullable(); // Terhitung Mulai Tanggal
            $table->boolean('is_aktif')->default(true); // Status aktif saat ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_fungsional');
        Schema::dropIfExists('karyawan_jabatan_fungsional');
    }
};