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
        Schema::table('pemusnahan', function (Blueprint $table) {
            //
            $table->foreignId('user_id')
                ->nullable()
                ->after('aset_individual_id')
                ->constrained('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemusnahan', function (Blueprint $table) {
            //// 1. Hapus Foreign Key (Konvensi penamaan: 'table_column_foreign')
            $table->dropConstrainedForeignId('user_id');

            // Alternatif yang lebih eksplisit:
            // $table->dropForeign(['user_id']); 

            // 2. Hapus Kolom 'user_id'
            $table->dropColumn('user_id');
        });
    }
};
