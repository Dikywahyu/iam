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
        Schema::create('feeder_profil_p_t_s', function (Blueprint $table) {
            $table->id();
            $table->text('id_perguruan_tinggi');
            $table->text('kode_perguruan_tinggi')->nullable();
            $table->text('nama_perguruan_tinggi')->nullable();
            $table->text('telepon')->nullable();
            $table->text('faximile')->nullable();
            $table->text('email')->nullable();
            $table->text('website')->nullable();
            $table->text('jalan')->nullable();
            $table->text('dusun')->nullable();
            $table->text('rt_rw')->nullable();
            $table->text('kelurahan')->nullable();
            $table->text('kode_pos')->nullable();
            $table->text('id_wilayah')->nullable();
            $table->text('nama_wilayah')->nullable();
            $table->text('lintang_bujur')->nullable();
            $table->text('bank')->nullable();
            $table->text('unit_cabang')->nullable();
            $table->text('nomor_rekening')->nullable();
            $table->text('mbs')->nullable();
            $table->text('luas_tanah_milik')->nullable();
            $table->text('luas_tanah_bukan_milik')->nullable();
            $table->text('sk_pendirian')->nullable();
            $table->date('tanggal_sk_pendirian')->nullable();
            $table->text('id_status_milik')->nullable();
            $table->text('nama_status_milik')->nullable();
            $table->text('status_perguruan_tinggi')->nullable();
            $table->text('sk_izin_operasional')->nullable();
            $table->date('tanggal_izin_operasional')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_profil_p_t_s');
    }
};
