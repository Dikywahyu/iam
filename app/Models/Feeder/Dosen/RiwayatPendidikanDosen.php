<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatPendidikanDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_pendidikan_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'id_bidang_studi',
        'nama_bidang_studi',
        'id_jenjang_pendidikan',
        'nama_jenjang_pendidikan',
        'id_gelar_akademik',
        'nama_gelar_akademik',
        'id_perguruan_tinggi',
        'nama_perguruan_tinggi',
        'fakultas',
        'tahun_lulus',
        'sks_lulus',
        'ipk',
    ];
}
