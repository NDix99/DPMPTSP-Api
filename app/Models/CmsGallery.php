<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsGallery extends Model
{
    protected $table = 'cms_gallery';

    protected $fillable = [
        'title',
        'description',
        'type',
        'image',
        'video_url',
        'thumbnail',
        'category',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];
}
