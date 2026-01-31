<?php

namespace App\Models\Feeder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;

class Dosen extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'feeder_dosen';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_dosen',
        'id_prodi',
        'nama_dosen',
        'nidn',
        'nip',
        'jenis_kelamin',
        'id_agama',
        'nama_agama',
        'tanggal_lahir',
        'id_status_aktif',
        'nama_status_aktif',
        'tempat_lahir',
        'nuptk',
        'nama_ibu_kandung',
        'nik',
        'npwp',
        'id_jenis_sdm',
        'nama_jenis_sdm',
        'no_sk_cpns',
        'tanggal_sk_cpns',
        'no_sk_pengangkatan',
        'mulai_sk_pengangkatan',
        'id_lembaga_pengangkatan',
        'nama_lembaga_pengangkatan',
        'id_pangkat_golongan',
        'nama_pangkat_golongan',
        'id_sumber_gaji',
        'nama_sumber_gaji',
        'jalan',
        'dusun',
        'rt',
        'rw',
        'ds_kel',
        'kode_pos',
        'id_wilayah',
        'nama_wilayah',
        'telepon',
        'handphone',
        'email',
        'status_pernikahan',
        'nama_suami_istri',
        'nip_suami_istri',
        'tanggal_mulai_pns',
        'id_pekerjaan_suami_istri',
        'nama_pekerjaan_suami_istri'
    ];

    public function employee()
    {
        return $this->hasOne(\App\Models\Gaji\Employee::class, 'feeder_dosen_id');
    }
}
