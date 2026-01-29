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
        Schema::create('gaji_employee_tax_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('gaji_employees')->onDelete('cascade')->unique();
            $table->string('npwp', 50)->nullable()->unique();
            $table->enum('ptkp_status', ['TK/0', 'K/0', 'K/1', 'K/2', 'K/3', 'KI/0', 'KI/1', 'KI/2', 'KI/3']);
            $table->date('start_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_employee_tax_details');
    }
};
