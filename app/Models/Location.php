<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'status',
        'description',
        'meta_content',
        'listing_for'
    ];

    protected $casts = [
        'listing_for' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'location_features')
            ->withPivot('value')
            ->withTimestamps();
    }

    public function propertyRelations()
    {
        return $this->hasMany(PropertyLocationRelation::class);
    }
}