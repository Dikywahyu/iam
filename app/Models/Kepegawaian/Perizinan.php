<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perizinan extends Model
{
    use HasFactory;

    protected $table = 'perizinans';

    protected $fillable = [
        'perizinan_id',
        'user_id',
        'jenis_izin',
        'tanggal_izin',
        'jam_mulai',
        'jam_selesai',
        'alasan',
        'bukti_lampiran',
        'status',
        'approved_by',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'user_id', 'user_id');
    }
}