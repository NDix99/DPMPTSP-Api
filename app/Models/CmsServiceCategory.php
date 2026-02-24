<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsServiceCategory extends Model
{
    protected $table = 'cms_service_categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function serviceDetails()
    {
        return $this->hasMany(CmsServiceDetail::class, 'category_id');
    }
}
