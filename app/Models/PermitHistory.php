<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitHistory extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'submission_id',
        'user_id',
        'action',
        'status_from',
        'status_to',
        'notes',
        'metadata',
        'created_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = now();
            }
        });
    }

    /**
     * Get the submission that owns the history.
     */
    public function submission()
    {
        return $this->belongsTo(PermitSubmission::class, 'submission_id');
    }

    /**
     * Get the user that made the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include histories by action.
     */
    public function scopeAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope a query to only include recent histories.
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Create a history record.
     */
    public static function log(
        int $submissionId,
        int $userId,
        string $action,
        ?string $statusFrom = null,
        ?string $statusTo = null,
        ?string $notes = null,
        ?array $metadata = null
    ): self {
        return self::create([
            'submission_id' => $submissionId,
            'user_id' => $userId,
            'action' => $action,
            'status_from' => $statusFrom,
            'status_to' => $statusTo,
            'notes' => $notes,
            'metadata' => $metadata,
        ]);
    }
}
