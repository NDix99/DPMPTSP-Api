<?php

namespace App\Http\Resources;

use App\Helpers\PermitHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermitHistoryResource extends JsonResource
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
            'action' => $this->action,
            'action_label' => PermitHelper::getActionLabel($this->action),
            'status_from' => $this->status_from,
            'status_from_label' => $this->status_from ? PermitHelper::getStatusLabel($this->status_from) : null,
            'status_to' => $this->status_to,
            'status_to_label' => $this->status_to ? PermitHelper::getStatusLabel($this->status_to) : null,
            'notes' => $this->notes,
            'metadata' => $this->metadata,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'role' => $this->user->role,
            ],
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
