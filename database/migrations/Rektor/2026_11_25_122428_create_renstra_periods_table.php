<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('renstra_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: RENSTRA-2529
            $table->string('name'); // Contoh: Renstra 2025-2029
            $table->year('start_year');
            $table->year('end_year');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('renstra_periods');
    }
};