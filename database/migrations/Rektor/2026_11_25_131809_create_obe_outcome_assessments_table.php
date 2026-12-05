<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obe_outcome_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obe_program_outcome_id')->constrained('obe_program_outcomes')->cascadeOnDelete();
            $table->string('academic_year'); // Contoh: 2025/2026
            $table->string('semester'); // Ganjil / Genap
            $table->string('cohort_year')->nullable(); // Angkatan mahasiswa (misal: 2023)
            $table->decimal('achieved_score', 5, 2); // Rata-rata skor ketercapaian CPL
            $table->decimal('passing_student_percentage', 5, 2)->default(0); // % mahasiswa yang melampaui ambang batas CPL
            $table->text('evaluation_analysis')->nullable(); // Analisis evaluasi ketercapaian
            $table->text('cqi_action_plan')->nullable(); // Rencana Continuous Quality Improvement (CQI) semester depan
            $table->string('evidence_file_path')->nullable(); // Portofolio asesmen / berita acara rapat evaluasi kurikulum
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obe_outcome_assessments');
    }
};