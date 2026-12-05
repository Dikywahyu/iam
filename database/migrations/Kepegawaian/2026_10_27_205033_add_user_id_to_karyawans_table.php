<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            // Menambahkan foreign key ke tabel users (pastikan tabel users menggunakan unsignedBigInteger untuk id)
            $table->unsignedBigInteger('user_id_login')->nullable()->after('id');
            $table->foreign('user_id_login')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $table->dropForeign(['user_id_login']);
            $table->dropColumn('user_id_login');
        });
    }
};
