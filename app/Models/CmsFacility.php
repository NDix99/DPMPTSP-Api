<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsFacility extends Model
{
    protected $table = 'cms_facilities';

    protected $fillable = [
        'name',
        'description',
        'image',
        'category',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
