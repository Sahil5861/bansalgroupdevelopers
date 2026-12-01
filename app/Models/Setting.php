<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    protected $fillable = [
        'site_name',
        'site_tagline',
        'site_url',
        'contact_email',
        'contact_alt_email',
        'contact_phone',
        'contact_alt_phone',
        'whatsapp_number',
        'working_hours',
        'office_address',
        'google_map_url',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'twitter_url',
        'footer_description',
        'footer_copyright',
        'footer_bottom_text',
        'theme_id',
        'theme_preset',
        'theme_primary',
        'theme_accent',
        'theme_background',
        'theme_text',
        'theme_font',
        'theme_layout',
        'theme_mode',
    ];
}
