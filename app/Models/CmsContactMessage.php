<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsContactMessage extends Model
{
    protected $table = 'cms_contact_messages';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'category',
        'message',
        'status',
        'reply',
        'replied_at',
        'replied_by'
    ];

    protected $casts = [
        'replied_at' => 'datetime'
    ];
}
