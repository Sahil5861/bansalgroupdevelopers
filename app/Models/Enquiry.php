<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'help',
        'message',
        'status',
        'approval',
    ];

    protected $casts = [
        'approval' => 'boolean',
    ];
}