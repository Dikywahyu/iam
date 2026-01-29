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
        Schema::create('stok_habis_pakai', function (Blueprint $table) {
            $table->id();

            // Relasi ke Jenis Barang (hanya untuk barang yang sifat_aset='Habis Pakai')
            $table->foreignId('jenis_barang_id')->constrained('jenis_barang')->onDelete('cascade');

            // Jumlah stok yang tersedia saat ini
            $table->unsignedInteger('kuantitas_tersedia')->default(0);

            // Harga rata-rata per unit (opsional, untuk pelaporan biaya)
            $table->decimal('harga_rata_rata', 15, 2)->default(0);

            $table->timestamps();

            // Pastikan tidak ada duplikasi jenis barang di tabel stok
            $table->unique('jenis_barang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_habis_pakai');
    }
};
