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
        Schema::create('feeder_penugasan_dosen', function (Blueprint $table) {
            $table->id();
            $table->text('id_registrasi_dosen');
            $table->text('jk')->nullable();
            $table->text('id_dosen')->nullable();
            $table->text('nama_dosen')->nullable();
            $table->text('nidn')->nullable();
            $table->text('nuptk')->nullable();
            $table->text('id_tahun_ajaran')->nullable();
            $table->text('nama_tahun_ajaran')->nullable();
            $table->text('id_perguruan_tinggi')->nullable();
            $table->text('nama_perguruan_tinggi')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('nama_program_studi')->nullable();
            $table->text('nomor_surat_tugas')->nullable();
            $table->text('tanggal_surat_tugas')->nullable();
            $table->text('mulai_surat_tugas')->nullable();
            $table->text('tgl_create')->nullable();
            $table->text('tgl_ptk_keluar')->nullable();
            $table->text('id_stat_pegawai')->nullable();
            $table->text('id_jns_keluar')->nullable();
            $table->text('id_ikatan_kerja')->nullable();
            $table->text('a_sp_homebase')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_penugasan_dosen');
    }
};
