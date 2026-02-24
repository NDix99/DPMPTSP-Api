<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsOfficeLocation extends Model
{
    protected $table = 'cms_office_locations';

    protected $fillable = [
        'name',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'latitude',
        'longitude',
        'is_main',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'order' => 'integer'
    ];
}
