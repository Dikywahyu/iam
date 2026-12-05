<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_references', function (Blueprint $table) {
            $table->id();
            $table->string('category')->index(); // iku_type, measurement_unit, progress_status, evidence_type, program_priority
            $table->string('code');
            $table->string('name');
            $table->string('color_hex', 20)->nullable(); // Contoh: #22C55E (Hijau), #EAB308 (Kuning), #EF4444 (Merah)
            $table->decimal('score_weight', 5, 2)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['category', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_references');
    }
};