<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyLocationRelation extends Model
{
    protected $fillable = [
        'property_id',
        'location_id',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}