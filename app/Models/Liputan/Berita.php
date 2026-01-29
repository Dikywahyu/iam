<?php

namespace App\Models\Liputan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasHashid;

class Berita extends Model
{
    //
    use HasFactory, HasHashid;

    protected $table = 'liputan_berita';

    protected $fillable = [
        'title',
        'keywords',
        'description',
        'content',
        'image_path',
        'user_id',
    ];

    protected $appends = [
        'hashid',
    ];

    protected $hidden = [
        'id',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
