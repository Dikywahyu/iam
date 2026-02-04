<?php

namespace App\Models\Feeder\Periode;

use Illuminate\Database\Eloquent\Model;

class PeriodePerkuliahan extends Model
{
    //
    protected $table = 'periode_perkuliahans';
    protected $guarded = [];

    /**
     * Helper untuk mendapatkan durasi semester dalam format objek Carbon
     * Mengingat data asli berupa string DD-MM-YYYY
     */
    public function getAwalAttribute()
    {
        return $this->tanggal_awal_perkuliahan ? \Carbon\Carbon::parse($this->tanggal_awal_perkuliahan) : null;
    }
}
