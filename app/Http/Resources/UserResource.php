<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'dinas_id' => $this->dinas_id,
            'dinas' => $this->whenLoaded('dinas', function () {
                return [
                    'id' => $this->dinas->id,
                    'code' => $this->dinas->code,
                    'name' => $this->dinas->name,
                    'description' => $this->dinas->description,
                ];
            }),
            'email_verified_at' => $this->email_verified_at,
            'status' => $this->email_verified_at ? 'active' : 'pending',
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Additional info
            'last_login' => $this->whenLoaded('activityLogs', function () {
                $lastLogin = $this->activityLogs()
                    ->where('type', 'login')
                    ->latest()
                    ->first();
                return $lastLogin ? $lastLogin->created_at : null;
            }),
            
            // Count submissions for USER role
            'application_count' => $this->when(
                $this->role === 'USER',
                function () {
                    return $this->permitSubmissions()->count();
                }
            ),
            
            // Count verifications for VERIFIKATOR role
            'verified_count' => $this->when(
                $this->role === 'VERIFIKATOR',
                function () {
                    return $this->verifiedSubmissions()->count();
                }
            ),
        ];
    }
}
