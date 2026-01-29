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
        Schema::table('feeder_dosen', function (Blueprint $table) {
            // 
            $table->string('tempat_lahir')->nullable()->after('nama_dosen');
            $table->string('nuptk')->nullable()->after('nidn');
            $table->string('nama_ibu_kandung')->nullable()->after('nuptk');
            $table->string('nik')->nullable()->after('nama_ibu_kandung');
            $table->string('npwp')->nullable()->after('nip');
            $table->string('id_jenis_sdm')->nullable()->after('npwp');
            $table->string('nama_jenis_sdm')->nullable()->after('id_jenis_sdm');
            $table->string('no_sk_cpns')->nullable()->after('nama_jenis_sdm');
            $table->string('tanggal_sk_cpns')->nullable()->after('no_sk_cpns');
            $table->string('no_sk_pengangkatan')->nullable()->after('tanggal_sk_cpns');
            $table->string('mulai_sk_pengangkatan')->nullable()->after('no_sk_pengangkatan');
            $table->string('id_lembaga_pengangkatan')->nullable()->after('mulai_sk_pengangkatan');
            $table->string('nama_lembaga_pengangkatan')->nullable()->after('id_lembaga_pengangkatan');
            $table->string('id_pangkat_golongan')->nullable()->after('nama_lembaga_pengangkatan');
            $table->string('nama_pangkat_golongan')->nullable()->after('id_pangkat_golongan');
            $table->string('id_sumber_gaji')->nullable()->after('nama_pangkat_golongan');
            $table->string('nama_sumber_gaji')->nullable()->after('id_sumber_gaji');
            $table->string('jalan')->nullable()->after('nama_sumber_gaji');
            $table->string('dusun')->nullable()->after('jalan');
            $table->string('rt')->nullable()->after('dusun');
            $table->string('rw')->nullable()->after('rt');
            $table->string('ds_kel')->nullable()->after('rw');
            $table->string('kode_pos')->nullable()->after('ds_kel');
            $table->string('id_wilayah')->nullable()->after('kode_pos');
            $table->string('nama_wilayah')->nullable()->after('id_wilayah');
            $table->string('telepon')->nullable()->after('nama_wilayah');
            $table->string('handphone')->nullable()->after('telepon');
            $table->string('email')->nullable()->after('handphone');
            $table->string('status_pernikahan')->nullable()->after('email');
            $table->string('nama_suami_istri')->nullable()->after('status_pernikahan');
            $table->string('nip_suami_istri')->nullable()->after('nama_suami_istri');
            $table->string('tanggal_mulai_pns')->nullable()->after('nip_suami_istri');
            $table->string('id_pekerjaan_suami_istri')->nullable()->after('tanggal_mulai_pns');
            $table->string('nama_pekerjaan_suami_istri')->nullable()->after('id_pekerjaan_suami_istri');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('feeder_dosen', function (Blueprint $table) {
            //
            $table->dropColumn([
                'tempat_lahir',
                'nuptk',
                'nama_ibu_kandung',
                'nik',
                'npwp',
                'id_jenis_sdm',
                'nama_jenis_sdm',
                'no_sk_cpns',
                'tanggal_sk_cpns',
                'no_sk_pengangkatan',
                'mulai_sk_pengangkatan',
                'id_lembaga_pengangkatan',
                'nama_lembaga_pengangkatan',
                'id_pangkat_golongan',
                'nama_pangkat_golongan',
                'id_sumber_gaji',
                'nama_sumber_gaji',
                'jalan',
                'dusun',
                'rt',
                'rw',
                'ds_kel',
                'kode_pos',
                'id_wilayah',
                'nama_wilayah',
                'telepon',
                'handphone',
                'email',
                'status_pernikahan',
                'nama_suami_istri',
                'nip_suami_istri',
                'tanggal_mulai_pns',
                'id_pekerjaan_suami_istri',
                'nama_pekerjaan_suami_istri'
            ]);
        });
    }
};
