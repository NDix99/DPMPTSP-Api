<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsAchievement extends Model
{
    protected $table = 'cms_achievements';

    protected $fillable = [
        'title',
        'description',
        'year',
        'image',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'year' => 'integer',
        'order' => 'integer'
    ];
}
