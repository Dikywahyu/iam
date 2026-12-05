<?php

namespace App\Models\Kepegawaian;

use App\Models\User;
use App\Models\Rektor\RectorProgram;
use App\Models\Rektor\ProgramUnitTarget;
use App\Models\Rektor\ExecutiveDisposition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnitKerja extends Model
{
    use SoftDeletes;

    protected $table = 'unit_kerjas';
    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    

    // Hierarki Induk & Sub-Unit (Rektorat -> Fakultas -> Prodi)
    public function parent()
    {
        return $this->belongsTo(UnitKerja::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(UnitKerja::class, 'parent_id')->orderBy('sort_order');
    }

    // Relasi ke banyak Penanggung Jawab (User)[cite: 1]
    public function penanggungJawab()
    {
        return $this->belongsToMany(User::class, 'unit_kerja_penanggung_jawab', 'unit_kerja_id', 'user_id')
                    ->withTimestamps();
    }

    // Relasi ke Karyawan yang ada di unit ini[cite: 1]
    public function karyawans()
    {
        return $this->hasMany(Karyawan::class, 'unit_kerja_id', 'id');
    }

    // Butir terstruktur Fungsi, Wewenang & Tanggung Jawab beserta relasi hubungan kerja
    public function items()
    {
        return $this->hasMany(UnitKerjaItem::class, 'unit_kerja_id')->orderBy('sort_order')->orderBy('id');
    }

    public function fungsiItems()
    {
        return $this->hasMany(UnitKerjaItem::class, 'unit_kerja_id')
            ->where('kategori', 'fungsi')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function wewenangItems()
    {
        return $this->hasMany(UnitKerjaItem::class, 'unit_kerja_id')
            ->where('kategori', 'wewenang')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function tanggungJawabItems()
    {
        return $this->hasMany(UnitKerjaItem::class, 'unit_kerja_id')
            ->where('kategori', 'tanggung_jawab')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    // --- RELASI MODUL PROGRAM KERJA REKTOR ---

    // Program Rektor di mana unit ini menjadi koordinator utama
    public function coordinatedPrograms()
    {
        return $this->hasMany(RectorProgram::class, 'lead_unit_kerja_id');
    }

    // Target program kerja yang dibebankan ke unit ini
    public function programTargets()
    {
        return $this->hasMany(ProgramUnitTarget::class, 'unit_kerja_id');
    }

    // Disposisi pimpinan yang ditujukan ke unit ini
    public function receivedDispositions()
    {
        return $this->hasMany(ExecutiveDisposition::class, 'recipient_unit_kerja_id');
    }
    
    // --- RELASI MODUL AMIA & OBE ---
    public function amiaAuditorAssignments()
    {
        return $this->hasMany(\App\Models\Rektor\AmiaAuditorAssignment::class, 'unit_kerja_id');
    }
    
    public function amiaFindings()
    {
        return $this->hasMany(\App\Models\Rektor\AmiaFinding::class, 'unit_kerja_id');
    }
    
    public function obeProgramOutcomes()
    {
        return $this->hasMany(\App\Models\Rektor\ObeProgramOutcome::class, 'unit_kerja_id');
    }
}