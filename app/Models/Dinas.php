<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dinas extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    /**
     * Get the users for the dinas.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the permit templates for the dinas.
     */
    public function permitTemplates()
    {
        return $this->hasMany(PermitTemplate::class);
    }

    /**
     * Get the permit submissions for the dinas.
     */
    public function permitSubmissions()
    {
        return $this->hasMany(PermitSubmission::class);
    }
}
