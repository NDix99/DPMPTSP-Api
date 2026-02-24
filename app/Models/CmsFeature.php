<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsFeature extends Model
{
    protected $table = 'cms_features';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
