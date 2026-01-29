<?php

namespace App\Models\Feeder\Nilai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;

class RiwayatNilaiMahasiswa extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_riwayat_nilai_mahasiswa';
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
        'nilai_angka',
        'nilai_huruf',
        'nilai_indeks',
        'nim',
        'nama_mahasiswa',
        'angkatan',
        'status_sync'
    ];
}
