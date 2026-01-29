<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class MahasiswaBimbingDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_mahasiswa_bimbing_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_aktivitas',
        'judul',
        'id_bimbing_mahasiswa',
        'id_kategori_kegiatan',
        'nama_kategori_kegiatan',
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'pembimbing_ke',
    ];
}
