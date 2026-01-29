<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatPenelitianDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_penelitian_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'id_penelitian',
        'judul_penelitian',
        'id_kelompok_bidang',
        'kode_kelompok_bidang',
        'nama_kelompok_bidang',
        'id_lembaga_iptek',
        'nama_lembaga_iptek',
        'tahun_kegiatan',
    ];
}
