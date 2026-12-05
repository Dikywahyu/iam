<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_evidences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_realization_id')->constrained('program_realizations')->cascadeOnDelete();
            $table->foreignId('evidence_type_id')->constrained('master_references')->restrictOnDelete();
            $table->string('document_title');
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->string('accreditation_standard_tag')->nullable(); // Contoh: Kriteria 9 - Luaran
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_evidences');
    }
};