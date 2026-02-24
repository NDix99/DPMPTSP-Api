<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsAnnouncement extends Model
{
    protected $table = 'cms_announcements';

    protected $fillable = [
        'title',
        'content',
        'type',
        'priority',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];
}
