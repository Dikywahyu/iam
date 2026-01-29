<?php

namespace App\Traits;

use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Support\Collection;

trait HasHashid
{
    public function getHashidAttribute()
    {
        return $this->getHashidsInstance()->encode($this->id);
    }

    public static function findByHashid($hashid)
    {
        $id = static::getHashidsInstance()->decode($hashid);
        if (empty($id)) {
            return null;
        }
        return static::find($id[0]);
    }

    public static function findManyByHashid(array $hashids)
    {
        $ids = collect($hashids)
            ->map(function ($hash) {
                $decoded = static::getHashidsInstance()->decode($hash);
                return $decoded[0] ?? null;
            })
            ->filter()
            ->values()
            ->toArray();

        return static::whereIn('id', $ids)->get();
    }

    public static function decodeHashid(string $hashid)
    {
        // Panggil instance Hashids
        $id = static::getHashidsInstance()->decode($hashid);

        // Mengembalikan ID database [0] jika berhasil didekode, atau null jika gagal.
        return $id[0] ?? null;
    }



    public function getRouteKeyName()
    {
        return 'hashid';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $id = $this->getHashidsInstance()->decode($value);

        if (empty($id)) {
            abort(404, "Invalid hashid");
        }

        return $this->where('id', $id[0])->firstOrFail();
    }


    private static function getHashidsInstance()
    {
        return new \Hashids\Hashids('08977507408@Diky', 6);
    }
}
