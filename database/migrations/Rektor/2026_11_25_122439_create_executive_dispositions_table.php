<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('executive_dispositions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_unit_target_id')->constrained('program_unit_targets')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('recipient_unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete();
            $table->text('instruction');
            $table->date('deadline_date')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->text('resolved_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('executive_dispositions');
    }
};