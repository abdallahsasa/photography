<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class GalleryItem extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'service_id',
        'title',
        'slug',
        'description',
        'location',
        'shoot_date',
        'is_featured',
        'is_active',
        'seo_title',
        'seo_description',
    ];

    public $translatable = [
        'title',
        'slug',
        'description',
        'location',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'shoot_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function registerMediaCollections(): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $this->addMediaCollection('gallery_items_images')->acceptsMimeTypes($allowedMimes);
        $this->addMediaCollection('seo_images')->singleFile()->acceptsMimeTypes($allowedMimes);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(500)
            ->format('webp')
            ->quality(82)
            ->performOnCollections('gallery_items_images');

        $this->addMediaConversion('preview')
            ->width(1000)
            ->format('webp')
            ->quality(84)
            ->performOnCollections('gallery_items_images');

        $this->addMediaConversion('fullscreen')
            ->width(1800)
            ->format('webp')
            ->quality(88)
            ->performOnCollections('gallery_items_images');
    }
}