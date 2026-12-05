<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amia_auditor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('amia_audit_period_id')->constrained('amia_audit_periods')->cascadeOnDelete();
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete(); // Unit Auditee
            $table->foreignId('auditor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('auditor_role')->default('Anggota Auditor'); // Ketua Auditor / Anggota Auditor
            $table->string('sk_assignment_number')->nullable(); // Nomor SK Penugasan Auditor
            $table->date('visit_date')->nullable(); // Jadwal visitasi / desk evaluation
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['amia_audit_period_id', 'unit_kerja_id', 'auditor_user_id'], 'amia_assignment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amia_auditor_assignments');
    }
};