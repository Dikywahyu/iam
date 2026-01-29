<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatSertifikasiDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_sertifikasi_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'nomor_peserta',
        'id_bidang_studi',
        'nama_bidang_studi',
        'id_jenis_sertifikasi',
        'nama_jenis_sertifikasi',
        'tahun_sertifikasi',
        'sk_sertifikasi',
    ];
}
