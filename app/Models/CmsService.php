<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsService extends Model
{
    protected $table = 'cms_services';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'link',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
