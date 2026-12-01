<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemePreset extends Model
{
    protected $fillable = [
        'key',
        'name',
        'subtitle',
        'mode',
        'colors',
        'is_active',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'colors' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}