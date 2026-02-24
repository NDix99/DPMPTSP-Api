<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsNews extends Model
{
    protected $table = 'cms_news';

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'content',
        'image',
        'category',
        'author',
        'published_at',
        'is_active',
        'is_featured',
        'views'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer'
    ];
}
