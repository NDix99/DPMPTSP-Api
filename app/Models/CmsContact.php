<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsContact extends Model
{
    protected $table = 'cms_contacts';

    protected $fillable = [
        'type',
        'label',
        'value',
        'icon',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
}
