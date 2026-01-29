<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class BimbinganDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_bimbingan_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_kategori_kegiatan',
        'id_bimbing_mahasiswa',
        'id_aktivitas',
        'id_registrasi_mahasiswa',
        'nama_mahasiswa',
        'nim',
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'pembimbing_ke',
        'jenis_aktivitas',
    ];
}
