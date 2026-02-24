<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsStat extends Model
{
    protected $table = 'cms_stats';

    protected $fillable = [
        'label',
        'value',
        'icon',
        'suffix',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
