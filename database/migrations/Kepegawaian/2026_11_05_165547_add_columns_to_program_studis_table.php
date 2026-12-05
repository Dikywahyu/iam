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
        Schema::table('karyawan', function (Blueprint $table) {
            // 1. Homebase (internal / external)
            $table->enum('homebase', ['internal', 'external'])->default('internal')->after('unit_kerja');

            // 2. NIDN & NUPTK (nullable)
            $table->string('nidn', 20)->nullable()->after('homebase');
            $table->string('nuptk', 20)->nullable()->after('nidn');
            $table->string('id_prodi', 50)->nullable()->after('nuptk');

            // 3. Type / Tipe Pegawai (Tendik, Dosen tetap, Dosen LB, Outsourcing)
            $table->enum('type', ['Tendik', 'Dosen tetap', 'Dosen LB', 'Outsourcing'])->nullable()->after('nuptk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn([
                'homebase',
                'nidn',
                'nuptk',
                'type'
            ]);
        });
    }
};