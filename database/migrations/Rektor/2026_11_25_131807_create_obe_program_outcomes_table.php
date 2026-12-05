<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obe_program_outcomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete(); // Unit Prodi
            $table->foreignId('strategic_pillar_id')->nullable()->constrained('strategic_pillars')->nullOnDelete(); // Link ke IKU Pendidikan
            $table->foreignId('domain_category_id')->nullable()->constrained('master_references')->nullOnDelete(); // Sikap, Pengetahuan, Keterampilan Umum/Khusus
            $table->string('curriculum_version'); // Contoh: Kurikulum OBE 2025
            $table->string('code'); // Contoh: CPL-01
            $table->text('description'); // Rumusan CPL
            $table->decimal('target_passing_score', 5, 2)->default(70.00); // Batas minimal ketercapaian (misal: 70.00 atau 3.00)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obe_program_outcomes');
    }
};