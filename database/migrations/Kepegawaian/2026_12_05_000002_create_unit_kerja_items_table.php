<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerja_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete();
            $table->string('kategori', 30); // fungsi, wewenang, tanggung_jawab
            $table->text('uraian');
            $table->string('hubungan_kerja_lainnya')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['unit_kerja_id', 'kategori']);
        });

        Schema::create('unit_kerja_item_relasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kerja_item_id')->constrained('unit_kerja_items')->cascadeOnDelete();
            $table->foreignId('related_unit_kerja_id')->constrained('unit_kerjas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['unit_kerja_item_id', 'related_unit_kerja_id'], 'uk_item_relasi_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_kerja_item_relasi');
        Schema::dropIfExists('unit_kerja_items');
    }
};
