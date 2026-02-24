<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CmsServiceDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'category' => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug
            ],
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'requirements' => $this->requirements,
            'process' => $this->process,
            'duration' => $this->duration,
            'cost' => $this->cost,
            'contact_person' => $this->contact_person,
            'is_active' => $this->is_active,
            'order' => $this->order
        ];
    }
}
