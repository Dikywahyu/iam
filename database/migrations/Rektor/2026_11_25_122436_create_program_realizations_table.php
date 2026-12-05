<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_realizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_unit_target_id')->constrained('program_unit_targets')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('period_month'); // 1 - 12
            $table->unsignedTinyInteger('period_quarter'); // 1 - 4
            $table->decimal('achieved_value', 12, 2)->default(0);
            $table->decimal('budget_absorbed', 15, 2)->default(0);
            $table->text('achievement_notes');
            $table->text('obstacles')->nullable();
            $table->text('follow_up_plan')->nullable();
            $table->foreignId('verification_status_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_realizations');
    }
};