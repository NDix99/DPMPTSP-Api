<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsHero extends Model
{
    protected $table = 'cms_hero';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'badge',
        'image',
        'image_url',
        'cta_text',
        'cta_link',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
