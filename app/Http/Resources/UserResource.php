<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'role_label' => $this->role ? \App\Enums\UserRole::from($this->role)->label() : null,
            'is_active' => $this->is_active,
            'tenant_id' => $this->tenant_id,
            'tenant' => $this->whenLoaded('tenant', function() {
                return new TenantResource($this->tenant);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}