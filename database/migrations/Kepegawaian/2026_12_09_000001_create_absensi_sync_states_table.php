<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_sync_states', function (Blueprint $table) {
            $table->id();
            $table->string('source_key')->unique();
            $table->string('endpoint_url')->nullable();
            $table->unsignedBigInteger('last_api_id')->default(0);
            $table->string('last_absensis_id')->nullable();
            $table->unsignedInteger('last_batch_count')->default(0);
            $table->string('last_status')->nullable();
            $table->text('last_message')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_sync_states');
    }
};
