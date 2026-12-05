<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amia_audit_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('renstra_period_id')->constrained('renstra_periods')->cascadeOnDelete();
            $table->string('code')->unique(); // Contoh: AMIA-2026-1
            $table->string('name'); // Contoh: Audit Mutu Internal Semester Ganjil 2026/2027
            $table->date('audit_start_date');
            $table->date('audit_end_date');
            $table->date('rtm_date')->nullable(); // Tanggal Rapat Tinjauan Manajemen
            $table->text('rtm_minutes_summary')->nullable(); // Notulensi / Keputusan RTM
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amia_audit_periods');
    }
};