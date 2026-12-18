<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class PackageAddon extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
        'description',
        'price',
        'supports_quantity',
        'max_quantity',
        'is_active',
        'sort_order',
    ];

    public $translatable = [
        'name',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'supports_quantity' => 'boolean',
        'max_quantity' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(ServicePackage::class, 'package_addon_service_package')
            ->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
