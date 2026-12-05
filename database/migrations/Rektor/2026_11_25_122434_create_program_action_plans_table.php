<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_action_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_unit_target_id')->constrained('program_unit_targets')->cascadeOnDelete();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('activity_name');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget_needed', 15, 2)->default(0);
            $table->decimal('completion_percentage', 5, 2)->default(0);
            $table->foreignId('status_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_action_plans');
    }
};