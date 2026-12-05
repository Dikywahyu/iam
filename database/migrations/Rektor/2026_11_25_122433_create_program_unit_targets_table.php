<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_unit_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rector_program_id')->constrained('rector_programs')->cascadeOnDelete();
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete();
            $table->year('fiscal_year');
            $table->foreignId('measurement_unit_id')->constrained('master_references')->restrictOnDelete();
            $table->decimal('target_q1', 12, 2)->default(0);
            $table->decimal('target_q2', 12, 2)->default(0);
            $table->decimal('target_q3', 12, 2)->default(0);
            $table->decimal('target_q4', 12, 2)->default(0);
            $table->decimal('target_annual', 12, 2)->default(0);
            $table->decimal('budget_allocated', 15, 2)->default(0);
            $table->decimal('weight_percentage', 5, 2)->default(0);
            $table->foreignId('status_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_unit_targets');
    }
};