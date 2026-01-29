<?php

namespace App\Models\Feeder\Dosen;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class AktivitasMengajarDosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_aktivitas_mengajar_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_registrasi_dosen',
        'id_dosen',
        'nama_dosen',
        'id_periode',
        'nama_periode',
        'id_prodi',
        'nama_program_studi',
        'id_matkul',
        'nama_mata_kuliah',
        'id_kelas',
        'nama_kelas_kuliah',
        'rencana_minggu_pertemuan',
        'realisasi_minggu_pertemuan',
    ];
}
