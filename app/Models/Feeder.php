<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasHashid;
use Illuminate\Support\Facades\Crypt;

class Feeder extends Model
{
    use HasFactory, HasHashid; // <-- Gunakan Trait di sini

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode',
        'url',
        'username',
        'password',
        'is_active',
    ];


    protected $appends = ['hashid'];

    /**
     * The attributes that should be hidden for serialization.
     * Password TIDAK BOLEH dikirimkan dalam respons JSON.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password', // <-- Sembunyikan kolom password
    ];

    public function resolveRouteBinding($value, $field = null)
    {
        // Panggil method findByHashid dari trait untuk mencari model
        return static::findByHashid($value);
    }

    public function setPasswordAttribute($value)
    {
        // Hanya mengenkripsi jika nilainya tidak kosong
        if (!empty($value)) {
            $this->attributes['password'] = Crypt::encryptString($value);
        }
    }

    public function getApiPasswordAttribute()
    {
        try {
            return Crypt::decryptString($this->password);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Tangani error dekripsi, misalnya jika APP_KEY berubah
            return null;
        }
    }
}
