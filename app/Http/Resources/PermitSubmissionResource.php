<?php

namespace App\Http\Resources;

use App\Helpers\PermitHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermitSubmissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'submission_number' => $this->submission_number,
            'form_data' => $this->form_data,
            'notes' => $this->notes,
            'status' => $this->status,
            'status_label' => PermitHelper::getStatusLabel($this->status),
            'status_color' => PermitHelper::getStatusColor($this->status),
            
            // Template info
            'template' => [
                'id' => $this->template->id,
                'code' => $this->template->code,
                'name' => $this->template->name,
                'category' => $this->template->category,
                'estimated_days' => $this->template->estimated_days,
                'fee' => $this->template->fee,
                'fee_formatted' => 'Rp ' . number_format($this->template->fee, 0, ',', '.'),
                'form_schema' => $this->template->form_fields, // Already cast to array
            ],
            
            // User info
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],
            
            // Dinas info
            'dinas' => [
                'id' => $this->dinas->id,
                'code' => $this->dinas->code,
                'name' => $this->dinas->name,
            ],
            
            // Verification info
            'verification' => [
                'verified_by' => $this->when($this->verified_by, [
                    'id' => $this->verifier?->id,
                    'name' => $this->verifier?->name,
                ]),
                'verified_at' => $this->verified_at?->toISOString(),
                'verification_notes' => $this->verification_notes,
            ],
            
            // Approval info
            'approval' => [
                'approved_by' => $this->when($this->approved_by, [
                    'id' => $this->approver?->id,
                    'name' => $this->approver?->name,
                ]),
                'approved_at' => $this->approved_at?->toISOString(),
                'approval_notes' => $this->approval_notes,
            ],
            
            // PDF info
            'pdf' => [
                'path' => $this->pdf_path,
                'filename' => $this->pdf_filename,
                'url' => $this->pdf_path ? url('storage/' . $this->pdf_path) : null,
            ],
            
            // Dates
            'submitted_at' => $this->submitted_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'expired_at' => $this->expired_at?->toDateString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Relationships
            'documents' => PermitDocumentResource::collection($this->whenLoaded('documents')),
            'histories' => PermitHistoryResource::collection($this->whenLoaded('histories')),
            
            // Helper flags
            'can_edit' => $this->isEditable(),
            'can_submit' => $this->canBeSubmitted(),
            'can_verify' => $this->canBeVerified(),
            'can_approve' => $this->canBeApproved(),
            'is_completed' => $this->isCompleted(),
            'has_all_documents' => $this->hasAllRequiredDocuments(),
            'all_documents_verified' => $this->allDocumentsVerified(),
        ];
    }
}
