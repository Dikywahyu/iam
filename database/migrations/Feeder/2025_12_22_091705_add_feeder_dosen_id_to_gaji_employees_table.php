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
            // Menambahkan foreign key feeder_dosen_id setelah kolom user_id
            $table->foreignId('feeder_dosen_id')
                ->nullable()
                ->after('user_id')
                ->constrained('feeder_dosen')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gaji_employees', function (Blueprint $table) {
            //
            $table->dropForeign(['feeder_dosen_id']);
            $table->dropColumn('feeder_dosen_id');
        });
    }
};
