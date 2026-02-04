<?php

namespace App\Models\Feeder\MataKuliah;

use Illuminate\Database\Eloquent\Model;

class ListKurikulum extends Model
{
    //
    protected $table = 'list_kurikulums';
    protected $guarded = [];

    /**
     * Relasi ke daftar mata kuliah yang ada di dalam kurikulum ini (Modul 16)
     */
    public function matkul_kurikulum()
    {
        return $this->hasMany(MatkulKurikulum::class, 'id_kurikulum', 'id_kurikulum');
    }

    /**
     * Relasi ke Program Studi
     */
    public function prodi()
    {
        return $this->belongsTo(\App\Models\Feeder\Prodi::class, 'id_prodi', 'id_prodi');
    }
}
