<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KaryawanJabatanFungsional extends Model
{
    use HasFactory;

    protected $table = 'karyawan_jabatan_fungsional';
    protected $guarded = ['id'];

    /**
     * Relasi ke tabel Karyawan
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }

    /**
     * Relasi ke Master Jabatan Fungsional
     */
    public function jabatanFungsional()
    {
        return $this->belongsTo(JabatanFungsional::class, 'jabatan_fungsional_id', 'id');
    }
}