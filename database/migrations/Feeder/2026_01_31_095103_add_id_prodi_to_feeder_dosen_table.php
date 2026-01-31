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
        Schema::table('feeder_dosen', function (Blueprint $table) {
            //
            $table->string('id_prodi')->nullable()->after('id_dosen');

            $table->foreign('id_prodi')
                ->references('id_prodi')
                ->on('feeder_prodi')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feeder_dosen', function (Blueprint $table) {
            //
            $table->dropForeign(['id_prodi']);
            $table->dropColumn('id_prodi');
        });
    }
};
