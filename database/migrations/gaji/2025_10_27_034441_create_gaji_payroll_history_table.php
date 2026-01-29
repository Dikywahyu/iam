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
        Schema::create('gaji_payroll_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('gaji_employees')->onDelete('restrict');
            $table->foreignId('period_id')->constrained('gaji_payroll_periods')->onDelete('restrict');

            $table->enum('status', ['Draft', 'Final', 'Paid'])->default('Draft');

            // Ringkasan Total
            $table->decimal('total_earnings', 15, 2);
            $table->decimal('total_deductions', 15, 2);
            $table->decimal('net_salary', 15, 2); // Gaji Bersih

            // Kolom Audit
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();

            // Setiap karyawan hanya memiliki satu riwayat per periode
            $table->unique(['employee_id', 'period_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_payroll_history');
    }
};
