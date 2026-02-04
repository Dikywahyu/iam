<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_perkuliahans', function (Blueprint $table) {
            $table->id();

            // Identitas Prodi & Semester
            $table->uuid('id_prodi')->index();
            $table->string('nama_program_studi', 100);
            $table->string('id_semester', 5)->index();
            $table->string('nama_semester', 50);

            // Target & Statistik PMB (Data ini berguna untuk sistem PMB yang sedang Anda kembangkan)
            $table->integer('jumlah_target_mahasiswa_baru')->default(0);
            $table->integer('calon_ikut_seleksi')->default(0);
            $table->integer('calon_lulus_seleksi')->default(0);
            $table->integer('daftar_sbg_mhs')->default(0);
            $table->integer('pst_undur_diri')->default(0);

            // Kalender Akademik (Disimpan sebagai string sesuai format JSON: DD-MM-YYYY)
            $table->string('tanggal_awal_perkuliahan', 12)->nullable();
            $table->string('tanggal_akhir_perkuliahan', 12)->nullable();
            $table->integer('jml_mgu_kul')->default(0);

            // Metode & Metadata
            $table->string('metode_kul')->nullable();
            $table->string('metode_kul_eks')->nullable();
            $table->string('tgl_create')->nullable();
            $table->string('last_update')->nullable();

            // Status Sinkronisasi
            $table->string('status_sync', 50)->default('belum sync');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_perkuliahans');
    }
};
