<?php

namespace App\Models\Kepegawaian;

use Illuminate\Database\Eloquent\Model;

class JenisCuti extends Model
{
    protected $table = 'jenis_cutis';
    protected $guarded = ['id'];

    protected $casts = [
        'counts_toward_annual_quota' => 'boolean',
        'is_active'                  => 'boolean',
        'max_per_year'               => 'integer',
        'max_per_month'              => 'integer',
        'max_days_per_request'       => 'integer',
        'sort_order'                 => 'integer',
    ];
}
