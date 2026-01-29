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
        Schema::create('task_progress_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('task_user_id')->constrained('task_user')->onDelete('cascade');

            // [Perbaikan Utama] Progres dalam persentase (0-100)
            $table->unsignedTinyInteger('percentage_complete')
                ->default(0)
                ->comment('Progres dalam persen (0-100)');

            // Ringkasan singkat tentang apa yang telah dicapai
            $table->string('summary', 255);

            // Keterangan atau deskripsi progres yang mendetail
            $table->text('notes')->nullable();

            // Relasi ke User yang melaporkan
            $table->foreignId('reported_by_user_id')
                ->constrained('users')
                ->onDelete('restrict')
                ->comment('User yang melaporkan progres');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_progress_logs');
    }
};
