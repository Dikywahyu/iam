<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amia_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('amia_audit_period_id')->constrained('amia_audit_periods')->cascadeOnDelete();
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete();
            $table->foreignId('strategic_pillar_id')->nullable()->constrained('strategic_pillars')->nullOnDelete();
            $table->foreignId('program_unit_target_id')->nullable()->constrained('program_unit_targets')->nullOnDelete();
            $table->foreignId('auditor_user_id')->constrained('users')->restrictOnDelete();

            // Referensi dinamis dari master_references: KS (Kesesuaian), OB (Observasi), KTS_MINOR, KTS_MAYOR
            $table->foreignId('finding_category_id')->constrained('master_references')->restrictOnDelete();

            $table->text('finding_description'); // Uraian temuan (PLOR: Problem, Location, Objective, Reference)
            $table->text('root_cause_analysis')->nullable(); // Analisis akar masalah oleh Auditee
            $table->text('corrective_action_plan')->nullable(); // Rencana Tindakan Koreksi (PTK)
            $table->text('preventive_action_plan')->nullable(); // Rencana Tindakan Pencegahan
            $table->date('correction_deadline')->nullable();

            // Status PTK dinamis (Open, In Progress, Verified, Closed)
            $table->foreignId('ptk_status_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->text('auditor_closing_notes')->nullable(); // Catatan verifikasi penutupan temuan oleh Auditor
            $table->timestamp('closed_at')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amia_findings');
    }
};