<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermitSubmission extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'submission_number',
        'template_id',
        'user_id',
        'dinas_id',
        'form_data',
        'notes',
        'status',
        'verified_by',
        'verified_at',
        'verification_notes',
        'approved_by',
        'approved_at',
        'approval_notes',
        'pdf_path',
        'pdf_filename',
        'submitted_at',
        'completed_at',
        'expired_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'form_data' => 'array',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'submitted_at' => 'datetime',
        'completed_at' => 'datetime',
        'expired_at' => 'date',
    ];

    /**
     * Get the template that owns the submission.
     */
    public function template()
    {
        return $this->belongsTo(PermitTemplate::class, 'template_id');
    }

    /**
     * Get the user (applicant) that owns the submission.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the dinas that owns the submission.
     */
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    /**
     * Get the verifier user.
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the approver user.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the documents for the submission.
     */
    public function documents()
    {
        return $this->hasMany(PermitDocument::class, 'submission_id');
    }

    /**
     * Get the histories for the submission.
     */
    public function histories()
    {
        return $this->hasMany(PermitHistory::class, 'submission_id')->orderBy('created_at', 'desc');
    }

    /**
     * Scope a query to only include submissions by status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include submissions by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include submissions by dinas.
     */
    public function scopeByDinas($query, $dinasId)
    {
        return $query->where('dinas_id', $dinasId);
    }

    /**
     * Scope a query to only include recent submissions.
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Check if submission is editable.
     */
    public function isEditable(): bool
    {
        return in_array($this->status, ['DRAFT', 'REVISION']);
    }

    /**
     * Check if submission can be submitted.
     */
    public function canBeSubmitted(): bool
    {
        return $this->status === 'DRAFT';
    }

    /**
     * Check if submission can be verified.
     */
    public function canBeVerified(): bool
    {
        return $this->status === 'SUBMITTED';
    }

    /**
     * Check if submission can be approved.
     */
    public function canBeApproved(): bool
    {
        return $this->status === 'VERIFIED';
    }

    /**
     * Check if submission is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'COMPLETED';
    }

    /**
     * Check if all required documents are uploaded.
     */
    public function hasAllRequiredDocuments(): bool
    {
        if (!$this->template) {
            return true; // No template, no requirements
        }

        $requiredDocs = $this->template->required_documents ?? [];
        
        // Ensure it's an array
        if (!is_array($requiredDocs)) {
            $requiredDocs = json_decode($requiredDocs, true) ?? [];
        }
        
        $uploadedDocs = $this->documents()->pluck('document_type')->toArray();
        
        foreach ($requiredDocs as $required) {
            if (!in_array($required, $uploadedDocs)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Check if all documents are verified.
     */
    public function allDocumentsVerified(): bool
    {
        $totalDocs = $this->documents()->count();
        $verifiedDocs = $this->documents()->where('status', 'VERIFIED')->count();
        
        return $totalDocs > 0 && $totalDocs === $verifiedDocs;
    }
}
