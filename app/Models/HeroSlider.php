<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class HeroSlider extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'title',
        'subtitle',
        'button_text',
        'button_url',
        'focal_point',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'title',
        'subtitle',
        'button_text',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function focalPointClass(): string
    {
        return match ($this->focal_point) {
            'top' => 'object-top',
            'bottom' => 'object-bottom',
            'left' => 'object-left',
            'right' => 'object-right',
            'top-center' => 'object-[50%_20%]',
            default => 'object-center',
        };
    }

    public function registerMediaCollections(): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $this->addMediaCollection('hero_images')
            ->singleFile()
            ->acceptsMimeTypes($allowedMimes);

        $this->addMediaCollection('hero_images_mobile')
            ->singleFile()
            ->acceptsMimeTypes($allowedMimes);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('hero_desktop')
            ->width(1920)
            ->format('webp')
            ->quality(84)
            ->performOnCollections('hero_images');

        $this->addMediaConversion('hero_mobile')
            ->width(900)
            ->format('webp')
            ->quality(82)
            ->performOnCollections('hero_images', 'hero_images_mobile');
    }
}