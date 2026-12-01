<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_desc',
        'page_content',
        'status',
        'meta_content',
    ];
}