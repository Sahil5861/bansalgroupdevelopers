<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerImage extends Model
{
    //

    protected $fillable = [
        'slide_title',
        'slide_description',
        'slide_tagline',
        'slide_button_btn_text',
        'slide_button_url',
        'banner_image',
        'order',
        'status',
    ];
}
