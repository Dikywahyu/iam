<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('strategic_pillars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('renstra_period_id')->constrained('renstra_periods')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('strategic_pillars')->nullOnDelete();
            $table->foreignId('iku_category_id')->nullable()->constrained('master_references')->nullOnDelete();
            $table->string('code'); // Contoh: IKU-1.1
            $table->text('title');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('strategic_pillars');
    }
};