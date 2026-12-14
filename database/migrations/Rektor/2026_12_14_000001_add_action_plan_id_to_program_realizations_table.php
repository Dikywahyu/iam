<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('program_realizations') && !Schema::hasColumn('program_realizations', 'action_plan_id')) {
            Schema::table('program_realizations', function (Blueprint $table) {
                $table->unsignedBigInteger('action_plan_id')->nullable()->after('program_unit_target_id')->index();
                $table->foreign('action_plan_id')
                    ->references('id')
                    ->on('program_action_plans')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('program_realizations') && Schema::hasColumn('program_realizations', 'action_plan_id')) {
            Schema::table('program_realizations', function (Blueprint $table) {
                $table->dropForeign(['action_plan_id']);
                $table->dropColumn('action_plan_id');
            });
        }
    }
};
