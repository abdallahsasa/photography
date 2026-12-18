<?php

namespace App\Models;

use App\Services\CurrencyService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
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
        'usd_exchange_rate',
        'usd_exchange_rate_updated_at',
        'exchange_rate_mode',
        'manual_usd_exchange_rate',
        'auto_usd_exchange_rate',
        'exchange_rate_source',
        'exchange_rate_type',
        'exchange_rate_update_frequency',
        'exchange_rate_last_fetched_at',
        'exchange_rate_last_attempted_at',
        'exchange_rate_provider_timestamp',
        'exchange_rate_last_status',
        'exchange_rate_last_error',
    ];

    protected $casts = [
        'is_coming_soon' => 'boolean',
        'usd_exchange_rate' => 'decimal:4',
        'usd_exchange_rate_updated_at' => 'datetime',
        'manual_usd_exchange_rate' => 'decimal:4',
        'auto_usd_exchange_rate' => 'decimal:4',
        'exchange_rate_update_frequency' => 'integer',
        'exchange_rate_last_fetched_at' => 'datetime',
        'exchange_rate_last_attempted_at' => 'datetime',
        'exchange_rate_provider_timestamp' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (WebsiteSetting $setting): void {
            if ($setting->isDirty('usd_exchange_rate') && ! $setting->isDirty('usd_exchange_rate_updated_at')) {
                $setting->usd_exchange_rate_updated_at = $setting->usd_exchange_rate !== null
                    ? now()->utc()
                    : null;
            }
        });

        static::saved(function (): void {
            if (app()->bound(CurrencyService::class)) {
                app(CurrencyService::class)->clearCache();
            }
        });
    }

    public $translatable = [
        'site_name',
        'address',
        'default_seo_title',
        'default_seo_description',
    ];

    public function registerMediaCollections(): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes($allowedMimes);

        $this->addMediaCollection('portrait')
            ->singleFile()
            ->acceptsMimeTypes($allowedMimes);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('portrait_web')
            ->width(900)
            ->format('webp')
            ->quality(85)
            ->performOnCollections('portrait');
    }
}