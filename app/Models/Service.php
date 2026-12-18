<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class Service extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'title',
        'note',
        'slug',
        'short_description',
        'description',
        'starting_price',
        'is_active',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    public $translatable = [
        'title',
        'note',
        'slug',
        'short_description',
        'description',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function packages()
    {
        return $this->hasMany(ServicePackage::class)->orderBy('sort_order');
    }

    public function galleryItems()
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /**
     * Single source of truth for starting price (in OLD SYP).
     * Uses explicit starting_price when configured; otherwise derives from the minimum active package price.
     */
    public function effectiveStartingPrice(): ?string
    {
        if ($this->starting_price !== null && $this->starting_price !== '') {
            return (string) $this->starting_price;
        }

        $packages = $this->relationLoaded('packages')
            ? $this->packages
            : $this->packages()->get(['price']);

        $min = $packages
            ->filter(fn ($pkg) => $pkg->price !== null && $pkg->price !== '' && (float) $pkg->price > 0)
            ->min(fn ($pkg) => (float) $pkg->price);

        return $min !== null ? number_format((float) $min, 2, '.', '') : null;
    }

    public function registerMediaCollections(): void
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $this->addMediaCollection('services_gallery')->acceptsMimeTypes($allowedMimes);
        $this->addMediaCollection('seo_images')->singleFile()->acceptsMimeTypes($allowedMimes);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')
            ->width(600)
            ->format('webp')
            ->quality(82)
            ->performOnCollections('services_gallery');

        $this->addMediaConversion('fullscreen')
            ->width(1800)
            ->format('webp')
            ->quality(86)
            ->performOnCollections('services_gallery');
    }
}