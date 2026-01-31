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
        Schema::table('feeder_list_nilai_perkuliahan_kelas', function (Blueprint $table) {
            //
            $table->text('bahasan_case')->nullable()->after('sks_sim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feeder_list_nilai_perkuliahan_kelas', function (Blueprint $table) {
            //
            $table->text('bahasan_case')->nullable()->after('sks_sim');
            $table->dropColumn('user_id');
        });
    }
};
