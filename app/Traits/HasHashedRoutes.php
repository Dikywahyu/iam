<?php

namespace App\Traits;

use Vinkla\Hashids\Facades\Hashids;

trait HasHashedRoutes
{
    /**
     * Get the hashed ID for route model binding
     * Accessor untuk mendapatkan hashed ID
     */
    public function getHashedIdAttribute()
    {
        return Hashids::encode($this->id);
    }

    /**
     * Decode hashed ID to original ID
     * Method static untuk decode hashed ID
     */
    public static function decodeHashedId($hashedId)
    {
        $decoded = Hashids::decode($hashedId);
        return !empty($decoded) ? $decoded[0] : null;
    }

    /**
     * Find model by hashed ID
     * Cari model berdasarkan hashed ID
     */
    public static function findByHashedId($hashedId)
    {
        $id = static::decodeHashedId($hashedId);
        return $id ? static::find($id) : null;
    }

    /**
     * Find model by hashed ID or fail
     * Cari model berdasarkan hashed ID atau throw 404
     */
    public static function findByHashedIdOrFail($hashedId)
    {
        $id = static::decodeHashedId($hashedId);
        return $id ? static::findOrFail($id) : abort(404);
    }

    /**
     * Get route key name for hashed routes
     * Override route key name jika diperlukan
     */
    public function getHashedRouteKeyName()
    {
        return 'hashed_id';
    }

    /**
     * Resolve route binding for hashed ID
     * Custom route binding resolver
     */
    public function resolveRouteBinding($value, $field = null)
    {
        // Jika field adalah hashed_id, decode dulu
        if ($field === 'hashed_id' || $this->getRouteKeyName() === 'hashed_id') {
            $id = static::decodeHashedId($value);
            return $id ? $this->where('id', $id)->first() : null;
        }

        // Default behavior untuk field lain
        return parent::resolveRouteBinding($value, $field);
    }
}
