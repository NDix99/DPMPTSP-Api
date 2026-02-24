<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermitDocumentResource extends JsonResource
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
            'submission_id' => $this->submission_id,
            'document_type' => $this->document_type,
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'file_size_human' => $this->file_size_human,
            'file_url' => $this->file_url,
            'status' => $this->status,
            'verified_by' => $this->when($this->verified_by, [
                'id' => $this->verifier?->id,
                'name' => $this->verifier?->name,
            ]),
            'verified_at' => $this->verified_at?->toISOString(),
            'verification_notes' => $this->verification_notes,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Helper flags
            'is_verified' => $this->isVerified(),
            'is_pending' => $this->isPending(),
            'is_rejected' => $this->isRejected(),
        ];
    }
}
