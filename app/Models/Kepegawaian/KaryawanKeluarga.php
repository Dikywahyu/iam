<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KaryawanKeluarga extends Model
{
    use HasFactory;

    protected $table = 'karyawan_keluargas';

    protected $guarded = ['id'];

    /**
     * Relasi ke tabel Karyawan
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }
}