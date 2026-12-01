<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Feature;

class Property extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'property_type_id',
        'property_code',
        'title',
        'slug',
        'feature_image',
        'description',
        'listing_type',
        'ownership_type',
        'area_size',
        'area_unit',
        'location',
        'price',
        'price_unit',
        'negotiable',
        'possession_status',
        'availability_status',
        'featured',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'area_size' => 'decimal:2',
            'price' => 'decimal:2',
            'negotiable' => 'boolean',
            'featured' => 'boolean',
            'status' => 'boolean',
        ];
    }

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }


    public function features()
    {
        return $this->belongsToMany(
            Feature::class,
            'property_features',
            'property_id',
            'feature_id'
        )->withTimestamps();
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)
            ->where('is_primary', true);
    }


    public function locationRelation()
    {
        return $this->hasOne(PropertyLocationRelation::class);
    }

    public function getlocation()
    {
        return $this->hasOneThrough(
            Location::class,
            PropertyLocationRelation::class,
            'property_id',
            'id',
            'id',
            'location_id'
        );
    }
}