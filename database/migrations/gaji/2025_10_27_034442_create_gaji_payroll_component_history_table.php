<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gaji_payroll_component_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_history_id')->constrained('gaji_payroll_history')->onDelete('cascade');
            $table->foreignId('component_id')->constrained('gaji_salary_components')->onDelete('restrict');

            // Nilai final komponen pada periode tersebut
            $table->decimal('amount', 15, 2);

            $table->timestamps();

            // Mencegah duplikasi component_id untuk history yang sama
            $table->unique(['payroll_history_id', 'component_id'], 'unique_payroll_component');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_payroll_component_history');
    }
};
