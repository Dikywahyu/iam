<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class DosenPengajarKelas extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_dosen_pengajar_kelas';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_aktivitas_mengajar',
        'id_registrasi_dosen',
        'id_dosen',
        'nidn',
        'nuptk',
        'nama_dosen',
        'id_kelas_kuliah',
        'nama_kelas_kuliah',
        'id_substansi',
        'sks_substansi_total',
        'rencana_minggu_pertemuan',
        'realisasi_minggu_pertemuan',
        'id_jenis_evaluasi',
        'nama_jenis_evaluasi',
        'id_prodi',
        'id_semester',
    ];
}
