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
        Schema::create('feeder_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->text('nama_mahasiswa')->nullable();
            $table->text('nipd')->nullable();
            $table->text('jenis_kelamin')->nullable();
            $table->text('tempat_lahir')->nullable();
            $table->text('tanggal_lahir')->nullable();
            $table->text('id_mahasiswa')->nullable();
            $table->text('id_agama')->nullable();
            $table->text('nama_agama')->nullable();
            $table->text('nik')->nullable();
            $table->text('nisn')->nullable();
            $table->text('npwp')->nullable();
            $table->text('id_negara')->nullable();
            $table->text('kewarganegaraan')->nullable();
            $table->text('jalan')->nullable();
            $table->text('dusun')->nullable();
            $table->text('rt')->nullable();
            $table->text('rw')->nullable();
            $table->text('kelurahan')->nullable();
            $table->text('kode_pos')->nullable();
            $table->text('id_wilayah')->nullable();
            $table->text('nama_wilayah')->nullable();
            $table->text('id_jenis_tinggal')->nullable();
            $table->text('nama_jenis_tinggal')->nullable();
            $table->text('id_alat_transportasi')->nullable();
            $table->text('nama_alat_transportasi')->nullable();
            $table->text('telepon')->nullable();
            $table->text('handphone')->nullable();
            $table->text('email')->nullable();
            $table->text('penerima_kps')->nullable();
            $table->text('nomor_kps')->nullable();
            $table->text('nik_ayah')->nullable();
            $table->text('nama_ayah')->nullable();
            $table->text('tanggal_lahir_ayah')->nullable();
            $table->text('id_pendidikan_ayah')->nullable();
            $table->text('nama_pendidikan_ayah')->nullable();
            $table->text('id_pekerjaan_ayah')->nullable();
            $table->text('nama_pekerjaan_ayah')->nullable();
            $table->text('id_penghasilan_ayah')->nullable();
            $table->text('nama_penghasilan_ayah')->nullable();
            $table->text('nik_ibu')->nullable();
            $table->text('nama_ibu_kandung')->nullable();
            $table->text('tanggal_lahir_ibu')->nullable();
            $table->text('id_pendidikan_ibu')->nullable();
            $table->text('nama_pendidikan_ibu')->nullable();
            $table->text('id_pekerjaan_ibu')->nullable();
            $table->text('nama_pekerjaan_ibu')->nullable();
            $table->text('id_penghasilan_ibu')->nullable();
            $table->text('nama_penghasilan_ibu')->nullable();
            $table->text('nama_wali')->nullable();
            $table->text('tanggal_lahir_wali')->nullable();
            $table->text('id_pendidikan_wali')->nullable();
            $table->text('nama_pendidikan_wali')->nullable();
            $table->text('id_pekerjaan_wali')->nullable();
            $table->text('nama_pekerjaan_wali')->nullable();
            $table->text('id_penghasilan_wali')->nullable();
            $table->text('nama_penghasilan_wali')->nullable();
            $table->text('id_kebutuhan_khusus_mahasiswa')->nullable();
            $table->text('nama_kebutuhan_khusus_mahasiswa')->nullable();
            $table->text('id_kebutuhan_khusus_ayah')->nullable();
            $table->text('nama_kebutuhan_khusus_ayah')->nullable();
            $table->text('id_kebutuhan_khusus_ibu')->nullable();
            $table->text('nama_kebutuhan_khusus_ibu')->nullable();
            $table->text('kode_perguruan_tinggi')->nullable();
            $table->text('ipk')->nullable();
            $table->text('total_sks')->nullable();
            $table->text('id_sms')->nullable();
            $table->text('id_prodi')->nullable();
            $table->text('id_status_mahasiswa')->nullable();
            $table->text('nim')->nullable();
            $table->text('id_periode')->nullable();
            $table->text('id_registrasi_mahasiswa')->nullable();
            $table->text('id_periode_keluar')->nullable();
            $table->text('tanggal_keluar')->nullable();
            $table->text('last_update')->nullable();
            $table->text('tgl_create')->nullable();
            $table->text('status_sync')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeder_mahasiswa');
    }
};
