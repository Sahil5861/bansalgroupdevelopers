<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LocationEnquiry extends Model
{
    protected $table = 'location_enquiries';
    
    protected $fillable = [
        'location_id',
        'name',
        'phone',
        'email',
        'message',
        'ip_address',
        'status',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}