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
}