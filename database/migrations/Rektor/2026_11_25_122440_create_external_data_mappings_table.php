<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_data_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('strategic_pillar_id')->constrained('strategic_pillars')->cascadeOnDelete();
            $table->string('source_system'); // SIAKAD, FEEDER, SIMPEG, LMS
            $table->string('endpoint_or_query_key');
            $table->string('sync_frequency')->default('daily');
            $table->timestamp('last_synced_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_data_mappings');
    }
};