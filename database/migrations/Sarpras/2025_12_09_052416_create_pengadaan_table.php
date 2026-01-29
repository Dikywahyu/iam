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
        Schema::create('pengadaan', function (Blueprint $table) {
            $table->id();
            // Pengadaan mereferensikan jenis barang, bukan aset individual
            $table->foreignId('jenis_barang_id')->constrained('jenis_barang')->onDelete('cascade');
            $table->string('nama_aset', 150);
            $table->date('tanggal_pengadaan');
            $table->unsignedInteger('jumlah'); // Jumlah unit yang dibeli
            $table->decimal('harga_satuan', 15, 2);
            $table->string('supplier', 150)->nullable();
            $table->string('status_pengadaan', 50)->default('Pengajuan');
            $table->boolean('aset_dibuat')->default(0);
            $table->index('tanggal_pengadaan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaan');
    }
};
