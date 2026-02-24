<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsServiceStat extends Model
{
    protected $table = 'cms_service_stats';

    protected $fillable = [
        'label',
        'value',
        'icon',
        'description',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
