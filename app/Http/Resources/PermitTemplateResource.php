<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermitTemplateResource extends JsonResource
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
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category,
            'blade_template_name' => $this->blade_template_name,
            'form_fields' => $this->form_fields,
            'field_mapping' => $this->field_mapping,
            'required_documents' => $this->required_documents,
            'estimated_days' => $this->estimated_days,
            'fee' => $this->fee,
            'fee_formatted' => 'Rp ' . number_format($this->fee, 0, ',', '.'),
            'is_active' => $this->is_active,
            'order' => $this->order,
            'dinas' => [
                'id' => $this->dinas->id,
                'code' => $this->dinas->code,
                'name' => $this->dinas->name,
            ],
            'submissions_count' => $this->whenCounted('submissions'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
