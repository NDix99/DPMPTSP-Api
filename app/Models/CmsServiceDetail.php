<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsServiceDetail extends Model
{
    protected $table = 'cms_service_details';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'processing_time',
        'difficulty',
        'requirements',
        'form_url',
        'status',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(CmsServiceCategory::class, 'category_id');
    }
}
