<?php

$modelsPath = __DIR__ . '/app/Models/';

$models = [
    'Service.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Service extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'title',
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

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('services_gallery');
        $this->addMediaCollection('seo_images')->singleFile();
    }
}
PHP,

    'ServicePackage.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ServicePackage extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'service_id',
        'title',
        'price',
        'duration',
        'edited_photos_count',
        'delivery_time',
        'features',
        'is_featured',
        'sort_order',
    ];

    public $translatable = [
        'title',
        'duration',
        'delivery_time',
        'features',
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
PHP,

    'GalleryItem.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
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
        $this->addMediaCollection('gallery_items_images');
        $this->addMediaCollection('seo_images')->singleFile();
    }
}
PHP,

    'Testimonial.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'client_name',
        'text',
        'rating',
        'service_id',
        'is_active',
    ];

    public $translatable = [
        'client_name',
        'text',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('testimonials_photos')->singleFile();
    }
}
PHP,

    'HeroSlider.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class HeroSlider extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasTranslations;

    protected $fillable = [
        'title',
        'subtitle',
        'button_text',
        'button_url',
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

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero_images')->singleFile();
    }
}
PHP,

    'Faq.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'service_id',
        'question',
        'answer',
        'sort_order',
        'is_active',
    ];

    public $translatable = [
        'question',
        'answer',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
PHP,

    'ContactMessage.php' => <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'service_id',
        'event_date',
        'message',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
PHP,

    'WebsiteSetting.php' => <<<'PHP'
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
    ];

    public $translatable = [
        'site_name',
        'address',
        'default_seo_title',
        'default_seo_description',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->singleFile();
    }
}
PHP,
];

foreach ($models as $filename => $content) {
    file_put_contents($modelsPath . $filename, $content);
    echo "Updated $filename\n";
}
