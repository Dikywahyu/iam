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
        Schema::create('feeder_referensi_jenjang_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->text('id_jenjang_didik');
            $table->text('nama_jenjang_didik')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_referensi_jenjang_pendidikan');
    }
};
