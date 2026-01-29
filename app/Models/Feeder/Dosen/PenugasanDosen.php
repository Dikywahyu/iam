<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class PenugasanDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_penugasan_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_registrasi_dosen',
        'jk',
        'id_dosen',
        'nama_dosen',
        'nidn',
        'nuptk',
        'id_tahun_ajaran',
        'nama_tahun_ajaran',
        'id_perguruan_tinggi',
        'nama_perguruan_tinggi',
        'id_prodi',
        'nama_program_studi',
        'nomor_surat_tugas',
        'tanggal_surat_tugas',
        'mulai_surat_tugas',
        'tgl_create',
        'tgl_ptk_keluar',
        'id_stat_pegawai',
        'id_jns_keluar',
        'id_ikatan_kerja',
        'a_sp_homebase',
    ];
}
