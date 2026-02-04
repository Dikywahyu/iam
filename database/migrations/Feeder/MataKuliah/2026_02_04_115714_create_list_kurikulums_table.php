<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('list_kurikulums', function (Blueprint $table) {
            $table->id();

            // Identitas Kurikulum (UUID)
            $table->uuid('id_kurikulum')->unique()->index();
            $table->string('nama_kurikulum', 150);

            // Relasi Prodi & Jenjang
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);
            $table->string('id_jenj_didik', 5);

            // Aturan Beban Studi
            $table->integer('jml_sem_normal')->default(8);
            $table->string('id_semester', 5)->index(); // Semester mulai berlaku
            $table->string('semester_mulai_berlaku', 50);

            // Detail SKS Lulus
            $table->integer('jumlah_sks_lulus');
            $table->integer('jumlah_sks_wajib');
            $table->integer('jumlah_sks_pilihan')->default(0);

            // Detail SKS Mata Kuliah (Decimal untuk akurasi)
            $table->decimal('jumlah_sks_mata_kuliah_wajib', 8, 2);
            $table->decimal('jumlah_sks_mata_kuliah_pilihan', 8, 2)->default(0);

            // Metadata & Sync
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('list_kurikulums');
    }
};
