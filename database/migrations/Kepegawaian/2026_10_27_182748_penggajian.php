<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Komponen Gaji
        Schema::create('komponen_gaji', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('type', ['tunjangan', 'potongan']);
            $table->boolean('is_taxable')->default(false);
            $table->enum('calculation_type', ['fix', 'formula']);
            $table->string('kode')->unique();
            $table->text('formula')->nullable();
            $table->timestamps();
        });

        // 2. Master Periode Gaji
        Schema::create('periode_gaji', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['draft', 'open', 'closed'])->default('draft');
            $table->timestamps();
        });

        // 3. Input Komponen Gaji Karyawan per Periode (Sebelum Direkap)
        Schema::create('gaji_karyawan_periode', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_gaji_id')->constrained('periode_gaji')->onDelete('cascade');
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->foreignId('komponen_gaji_id')->constrained('komponen_gaji')->onDelete('cascade');
            // Menyimpan nilai variabel input jika komponen menggunakan formula (misal: SKS_AJR = 15) 
            // atau nilai nominal override jika sifatnya fix/custom per periode.
            $table->decimal('nilai_variabel', 15, 2)->nullable(); 
            $table->timestamps();
        });

        // 4. Rekap Gaji (Header Hasil Hitung Akhir per Karyawan)
        Schema::create('rekap_gaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_gaji_id')->constrained('periode_gaji')->onDelete('cascade');
            $table->foreignId('karyawan_id')->constrained('karyawan')->onDelete('cascade');
            $table->decimal('gaji_pokok', 15, 2)->default(0);
            $table->decimal('total_tunjangan', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->decimal('total_pajak', 15, 2)->default(0);
            $table->decimal('gaji_bersih', 15, 2)->default(0);
            $table->enum('status_pembayaran', ['pending', 'paid'])->default('pending');
            $table->timestamps();
        });

        // 5. Detail Gaji Periode (Rincian Nominal Hasil Kalkulasi per Komponen)
        Schema::create('detail_gaji_periode', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekap_gaji_id')->constrained('rekap_gaji')->onDelete('cascade');
            $table->foreignId('komponen_gaji_id')->constrained('komponen_gaji')->onDelete('cascade');
            $table->decimal('nominal', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_gaji_periode');
        Schema::dropIfExists('rekap_gaji');
        Schema::dropIfExists('gaji_karyawan_periode');
        Schema::dropIfExists('periode_gaji');
        Schema::dropIfExists('komponen_gaji');
    }
};