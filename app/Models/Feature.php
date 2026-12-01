<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Property;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'status',
        'sort_order',
    ];

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'location_features')
            ->withPivot('value')
            ->withTimestamps();
    }

    public function properties()
    {
        return $this->belongsToMany(
            Property::class,
            'property_features',
            'feature_id',
            'property_id'
        )->withTimestamps();
    }
}