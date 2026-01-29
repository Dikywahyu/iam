<?php

namespace App\Models\Feeder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;

class Fakultas extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'feeder_fakultas';

    protected $appends = ['hashid'];

    protected $fillable = [
        'id_fakultas',
        'nama_fakultas',
        'status',
        'id_jenjang_pendidikan',
        'nama_jenjang_pendidikan',
    ];
}
