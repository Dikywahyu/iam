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
        Schema::create('tasks_budgets', function (Blueprint $table) {
            $table->id(); // Relasi ke Tugas
            $table->foreignId('task_id')->constrained()->onDelete('cascade');

            $table->string('description');
            // Tipe Decimal untuk mencatat mata uang
            $table->decimal('amount', 15, 2);

            // Relasi ke User yang mencatat anggaran
            $table->foreignId('created_by_user_id')
                ->constrained('users')
                ->onDelete('restrict') // User yang mencatat anggaran
                ->comment('User yang mencatat entri anggaran');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks_budgets');
    }
};
