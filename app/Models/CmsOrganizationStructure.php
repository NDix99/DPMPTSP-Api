<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsOrganizationStructure extends Model
{
    protected $table = 'cms_organization_structure';

    protected $fillable = [
        'name',
        'position',
        'level',
        'parent_id',
        'photo',
        'email',
        'phone',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
        'order' => 'integer'
    ];

    public function parent()
    {
        return $this->belongsTo(CmsOrganizationStructure::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CmsOrganizationStructure::class, 'parent_id');
    }
}
