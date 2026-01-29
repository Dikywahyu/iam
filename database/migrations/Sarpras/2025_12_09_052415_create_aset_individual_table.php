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
        Schema::create('aset_individual', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_barang_id')->constrained('jenis_barang')->onDelete('cascade');
            $table->string('nama_aset', 150);
            $table->string('kode_unik', 50)->unique();
            $table->string('kondisi', 50)->default('Baik');
            $table->string('status_aset', 50)->default('Tersedia'); // Tersedia, Dipinjam, Perbaikan, Musnah
            $table->date('tanggal_perolehan')->nullable();

            $table->index('kode_unik');
            $table->index('status_aset');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_individual');
    }
};
