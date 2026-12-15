<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = [
        'user_id',
        'nip_mesin',
        'id_user',
        'user_id_login',
        'first_name',
        'last_name',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'tanggal_masuk',
        'status_nikah',
        'phone',
        'email',
        'unit_kerja',
        'unit_kerja_id',
        'jabatan',
        'status_pegawai',
        'homebase',  
        'nidn',     
        'nuptk',    
        'id_prodi',    
        'type',
    ];
    
    public function riwayatJabatanFungsional()
    {
        return $this->hasMany(KaryawanJabatanFungsional::class, 'karyawan_id');
    }
    
    /**
     * Relasi ke Program Studi (jika satu karyawan/dosen membina program studi tertentu)
     */
    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'id_prodi', 'id');
    }
    
    // Relasi ke Model User bawaan Laravel
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id_login');
    }

    public function rfids()
    {
        return $this->hasMany(Rfid::class, 'user_id', 'user_id');
    }

    public function cutis()
    {
        return $this->hasMany(Cuti::class, 'user_id', 'user_id');
    }

    public function perizinans()
    {
        return $this->hasMany(Perizinan::class, 'user_id', 'user_id');
    }
    
    public function pendidikans()
    {
        return $this->hasMany(KaryawanPendidikan::class, 'karyawan_id', 'id');
    }
    
    public function keluargas()
    {
        return $this->hasMany(KaryawanKeluarga::class, 'karyawan_id', 'id');
    }
    
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
    
    public function gajiKaryawanPeriodes()
    {
        return $this->hasMany(GajiKaryawanPeriode::class, 'karyawan_id');
    }
    
    public function rekapGajis()
    {
        return $this->hasMany(RekapGaji::class, 'karyawan_id');
    }
}