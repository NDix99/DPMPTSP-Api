<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsAboutVisionMission extends Model
{
    protected $table = 'cms_about_vision_mission';

    protected $fillable = [
        'about_title',
        'about_content',
        'about_image',
        'vision_title',
        'vision_content',
        'mission_title',
        'mission_content',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}
