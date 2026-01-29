<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    protected $fillable = [
        // Informasi Dasar
        'site_title',
        'meta_description',
        'meta_keywords',

        // Media
        'logo_path',
        'favicon_path',
        'og_image_path',

        // Kontak
        'contact_email',
        'contact_phone',
        'contact_whatsapp',
        'contact_address',
        'contact_maps',

        // Sosial Media
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'youtube_url',
        'tiktok_url',

        // Tambahan
        'is_maintenance',
    ];

    protected $casts = [
        'is_maintenance' => 'boolean',
    ];
}
