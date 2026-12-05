<?php

namespace App\Models\Rektor;

use App\Traits\Hashidable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterReference extends Model
{
    use SoftDeletes, Hashidable;

    protected $guarded = ['id'];
    protected $appends = ['hashid'];

    protected $casts = [
        'score_weight' => 'decimal:2',
        'is_active'    => 'boolean',
    ];

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category)
                     ->where('is_active', true)
                     ->orderBy('sort_order');
    }
}