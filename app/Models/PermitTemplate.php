<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermitTemplate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'dinas_id',
        'code',
        'name',
        'description',
        'category',
        'blade_template_name',
        'form_fields',
        'field_mapping',
        'required_documents',
        'estimated_days',
        'fee',
        'is_active',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'form_fields' => 'array',
        'field_mapping' => 'array',
        'required_documents' => 'array',
        'estimated_days' => 'integer',
        'fee' => 'decimal:2',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the dinas that owns the template.
     */
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    /**
     * Get the submissions for the template.
     */
    public function submissions()
    {
        return $this->hasMany(PermitSubmission::class, 'template_id');
    }

    /**
     * Scope a query to only include active templates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope a query to filter by dinas.
     */
    public function scopeByDinas($query, $dinasId)
    {
        return $query->where('dinas_id', $dinasId);
    }

    /**
     * Get ordered templates.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy(\DB::raw('`order`'))->orderBy('name');
    }
}
