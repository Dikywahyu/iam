<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->longText('deskripsi')->nullable()->after('kode_unit');
            $table->longText('azas_peraturan')->nullable()->after('deskripsi');
            $table->longText('tugas')->nullable()->after('azas_peraturan');
            $table->longText('fungsi')->nullable()->after('tugas');
            $table->longText('wewenang')->nullable()->after('fungsi');
            $table->longText('tanggung_jawab')->nullable()->after('wewenang');
            $table->longText('hubungan_kerja')->nullable()->after('tanggung_jawab');
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->dropColumn([
                'deskripsi',
                'azas_peraturan',
                'tugas',
                'fungsi',
                'wewenang',
                'tanggung_jawab',
                'hubungan_kerja',
            ]);
        });
    }
};
