<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')
                ->constrained('unit_kerjas')->nullOnDelete();
            $table->string('level_type')->nullable()->after('kode_unit'); // Rektorat, Fakultas, Prodi, Biro, Lembaga
            $table->integer('sort_order')->default(0)->after('level_type');
            $table->boolean('is_active')->default(true)->after('sort_order');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'level_type', 'sort_order', 'is_active', 'deleted_at']);
        });
    }
};