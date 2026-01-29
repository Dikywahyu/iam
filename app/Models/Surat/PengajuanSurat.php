<?php

namespace App\Models\Surat;

use App\Traits\HasHashid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSurat extends Model
{
    use HasFactory, HasHashid;

    protected $table = 'pengajuan_surats';

    protected $fillable = [
        'user_id',
        'jenis_surat_id',
        'nomor_surat',
        'data_input',
        'status',
        'catatan_admin',
        'file_surat',
    ];


    protected $appends = ['hashid'];

    protected $casts = [
        'data_input' => 'array', // Menyimpan jawaban mahasiswa dalam bentuk JSON
    ];

    public function resolveRouteBinding($value, $field = null)
    {
        // Kita decode hashid menjadi ID asli menggunakan trait HasHashid
        // Asumsi di trait Anda ada fungsi decodeHashid atau decode
        $id = $this->decodeHashid($value);

        return $this->where('id', $id)->first() ?? abort(404);
    }


    /**
     * Relasi ke Mahasiswa (User)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /**
     * Relasi ke Master Jenis Surat
     */
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    /**
     * Helper untuk cek status
     */
    public function isPending()
    {
        return strtolower(trim($this->status)) === 'pending';
    }
    public function isDisetujui()
    {
        return strtolower(trim($this->status)) === 'disetujui';
    }
}
