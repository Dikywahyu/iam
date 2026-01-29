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
        Schema::table('gaji_employees', function (Blueprint $table) {
            //// Menambahkan kolom 'indn' dengan panjang 50
            $table->string('indn', 50)->nullable()->after('name'); 

            // Menambahkan kolom 'periode_gaji' sebagai integer
            // Gunakan integer jika isinya hanya 1 atau 2
            $table->integer('periode_gaji')->nullable(); 

            // Menambahkan kolom 'ket' untuk keterangan/catatan
            $table->string('ket', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gaji_employees', function (Blueprint $table) {
            //
            $table->dropColumn(['indn', 'periode_gaji', 'ket']);
        });
    }
};
