<?php

namespace App\Models\Surat;

use App\Traits\HasHashid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisSurat extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'jenis_surats';

    protected $fillable = [
        'nama_surat',
        'kode_surat',
        'format_nomor_surat',
        'fields',
        'is_active',
        'file_template',
    ];


    protected $appends = ['hashid'];

    protected $casts = [
        'fields' => 'array', // Otomatis jadi array saat diakses
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke pengajuan surat
     */
    public function pengajuan()
    {
        return $this->hasMany(PengajuanSurat::class, 'jenis_surat_id');
    }

    /**
     * Scope untuk mengambil jenis surat yang aktif saja
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
