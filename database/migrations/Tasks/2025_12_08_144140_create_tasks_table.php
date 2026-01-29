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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();

            // Status dan Prioritas
            $table->enum('current_status', ['Planning', 'In Progress', 'Testing', 'Completed', 'Blocked'])
                ->default('Planning')
                ->index();

            // Prioritas: 1=Low, 2=Medium (default), 3=High, 4=Urgent
            $table->unsignedTinyInteger('priority')->default(2)->index();

            // Relasi ke User pembuat
            $table->foreignId('created_by_user_id')
                ->constrained('users')
                ->onDelete('restrict') // Lebih aman menggunakan 'restrict' atau 'null' di sini
                ->comment('Pembuat Tugas');

            $table->dateTime('due_date')->nullable()->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
