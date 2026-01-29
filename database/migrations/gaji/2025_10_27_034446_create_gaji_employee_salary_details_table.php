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
        Schema::create('gaji_employee_salary_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('gaji_employees')->onDelete('cascade');
            $table->foreignId('component_id')->constrained('gaji_salary_components')->onDelete('restrict');

            // Besaran nilai untuk komponen tersebut (bisa nominal atau persentase)
            $table->decimal('amount', 15, 2);
            $table->date('effective_date'); // Tanggal mulai berlakunya nilai ini

            $table->timestamps();

            // Mencegah duplikasi component_id untuk employee_id yang sama pada effective_date yang sama
            $table->unique(['employee_id', 'component_id', 'effective_date'], 'unique_gaji_details');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_employee_salary_details');
    }
};
