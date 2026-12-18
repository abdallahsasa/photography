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
        'note',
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
        'note',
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

    public function addons()
    {
        return $this->belongsToMany(PackageAddon::class, 'package_addon_service_package')
            ->withTimestamps()
            ->orderBy('sort_order');
    }

    public function activeAddons()
    {
        return $this->addons()->where('package_addons.is_active', true);
    }
}