<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class WebsiteSetting extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'site_name',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'instagram_link',
        'facebook_link',
        'tiktok_link',
        'default_seo_title',
        'default_seo_description',
        'is_coming_soon',
    ];

    protected $casts = [
        'is_coming_soon' => 'boolean',
    ];

    public $translatable = [
        'site_name',
        'address',
        'default_seo_title',
        'default_seo_description',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }
}