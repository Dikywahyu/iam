<?php

namespace App\Models\Apps;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentValidation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_name',
        'signer_role',
        'signer_name',
        'identity_type',
        'identity_number',
        'token',
        'short_code',
        'file_path',
        'status',
        'scanned_count'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}