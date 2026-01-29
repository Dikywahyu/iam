<?php

namespace App\Models\Feeder\Nilai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatNilaiMahasiswaKomponenEvaluasi extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_nilai_mahasiswa_komponen_evaluasi';
    protected $appends = ['hashid'];

    protected $fillable = [
        'id_registrasi_mahasiswa',
        'id_prodi',
        'nama_program_studi',
        'id_periode',
        'id_matkul',
        'nama_mata_kuliah',
        'id_kelas',
        'nama_kelas_kuliah',
        'sks_mata_kuliah',
        'nim',
        'nama_mahasiswa',
        'nilai_komp_eval',
        'id_jns_eval',
        'nama',
        'nama_inggris',
        'urutan',
        'bobot',
        'id_komponen_evaluasi',
        'angkatan',
        'status_sync'
    ];
}
