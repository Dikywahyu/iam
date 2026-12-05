<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            // Sesuaikan posisi "after" dengan nama kolom terakhir di tabel Anda
            $table->string('jabatan')->nullable()->after('phone');
            $table->enum('status_pegawai', ['magang', 'prakaryawan', 'kontrak', 'tetap', 'non aktif'])->default('prakaryawan')->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['jabatan', 'status_pegawai']);
        });
    }
};
