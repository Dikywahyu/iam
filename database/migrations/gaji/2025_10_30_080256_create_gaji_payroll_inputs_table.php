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
        Schema::create('gaji_payroll_inputs', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke Karyawan
            $table->foreignId('employee_id')
                ->constrained('gaji_employees')
                ->onDelete('cascade');

            // Foreign Key ke Periode Gaji
            $table->foreignId('period_id')
                ->constrained('gaji_payroll_periods')
                ->onDelete('restrict'); // Periode harus ada

            // Nama Variabel (Contoh: SKS_INPUT, LEMBUR_JAM, BONUS_NILAI)
            $table->string('variable_key', 50);

            // Nilai Input (Jumlah SKS, Jam, Nominal Uang)
            $table->decimal('value', 15, 2);

            $table->timestamps();

            // Kunci Unik: Satu karyawan hanya boleh punya satu nilai per variabel per periode
            $table->unique(['employee_id', 'period_id', 'variable_key'], 'unique_payroll_variable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_payroll_inputs');
    }
};
