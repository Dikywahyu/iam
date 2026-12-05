<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Model;

class UnitKerjaItem extends Model
{
    protected $table = 'unit_kerja_items';
    protected $guarded = ['id'];
    protected $appends = ['related_unit_ids', 'hubungan_kerja_label'];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function relatedUnits()
    {
        return $this->belongsToMany(
            UnitKerja::class,
            'unit_kerja_item_relasi',
            'unit_kerja_item_id',
            'related_unit_kerja_id'
        )->withTimestamps();
    }

    public function getRelatedUnitIdsAttribute(): array
    {
        if (!$this->relationLoaded('relatedUnits')) {
            return [];
        }

        return $this->relatedUnits->pluck('id')->values()->all();
    }

    public function getHubunganKerjaLabelAttribute(): string
    {
        $parts = [];

        if ($this->relationLoaded('relatedUnits') && $this->relatedUnits->isNotEmpty()) {
            foreach ($this->relatedUnits as $unit) {
                $parts[] = $unit->nama_unit;
            }
        }

        if (!empty($this->hubungan_kerja_lainnya)) {
            $parts[] = trim($this->hubungan_kerja_lainnya);
        }

        return !empty($parts) ? implode(' - ', $parts) : '-';
    }
}
