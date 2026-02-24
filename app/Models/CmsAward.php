<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsAward extends Model
{
    protected $table = 'cms_awards';

    protected $fillable = [
        'title',
        'description',
        'year',
        'image',
        'issuer',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'year' => 'integer',
        'order' => 'integer'
    ];
}
