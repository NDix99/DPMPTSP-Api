<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsSocialMedia extends Model
{
    protected $table = 'cms_social_media';

    protected $fillable = [
        'platform',
        'url',
        'icon',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
