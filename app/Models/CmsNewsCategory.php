<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsNewsCategory extends Model
{
    protected $table = 'cms_news_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function news()
    {
        return $this->hasMany(CmsNews::class, 'category_id');
    }
}
