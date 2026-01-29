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
        Schema::create('gaji_employees', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 50)->unique(); // NIK
            $table->string('name', 150);
            $table->string('email', 150)->nullable();

            // Foreign Keys
            $table->foreignId('position_id')->constrained('gaji_positions')->onDelete('restrict');
            $table->foreignId('department_id')->nullable()->constrained('gaji_departments')->onDelete('set null');

            // User ID untuk Authentication (asumsi tabel 'users' ada)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_employees');
    }
};
