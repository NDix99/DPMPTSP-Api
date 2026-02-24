<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsContactInfo extends Model
{
    protected $table = 'cms_contact_info';

    protected $fillable = [
        'address',
        'phone',
        'fax',
        'email',
        'website',
        'working_hours',
        'map_embed',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}
