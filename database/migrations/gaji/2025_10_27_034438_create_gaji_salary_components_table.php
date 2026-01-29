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
        Schema::create('gaji_salary_components', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->enum('type', ['Tunjangan', 'Potongan']);
            $table->enum('calculation_type', ['Fixed', 'Percentage', 'Formula'])->default('Fixed');
            $table->text('formula')->nullable(); // Untuk menyimpan rumus perhitungan
            $table->boolean('is_fixed')->default(false); // Apakah nilai cenderung tetap atau variabel (lembur, bonus)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_salary_components');
    }
};
