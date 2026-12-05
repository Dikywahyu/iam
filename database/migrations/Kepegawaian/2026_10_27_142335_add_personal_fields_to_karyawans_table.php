<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('last_name'); // L / P
            $table->string('tempat_lahir')->nullable()->after('gender');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->text('alamat')->nullable()->after('tanggal_lahir');
            $table->date('tanggal_masuk')->nullable()->after('alamat'); // Untuk menghitung lama mengajar/bekerja
            $table->string('status_nikah')->nullable()->after('tanggal_masuk');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropColumn(['gender', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'tanggal_masuk', 'status_nikah']);
        });
    }
};