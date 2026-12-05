<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rector_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('renstra_period_id')->constrained('renstra_periods')->cascadeOnDelete();
            $table->foreignId('strategic_pillar_id')->constrained('strategic_pillars')->cascadeOnDelete();
            $table->foreignId('lead_unit_kerja_id')->nullable()->constrained('unit_kerjas')->nullOnDelete();
            $table->foreignId('priority_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('custom_fields')->nullable(); // Atribut dinamis tambahan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rector_programs');
    }
};