<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('k_r_s_mahasiswas', function (Blueprint $table) {
            $table->id(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('k_r_s_mahasiswas');
    }
};