<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('karyawan') && !Schema::hasColumn('karyawan', 'nip_mesin')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->string('nip_mesin', 50)->nullable()->after('user_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('karyawan') && Schema::hasColumn('karyawan', 'nip_mesin')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->dropColumn('nip_mesin');
            });
        }
    }
};
