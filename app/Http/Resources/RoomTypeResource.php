<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'capacity' => $this->capacity,
            'base_price_per_night' => $this->base_price_per_night,
            'extra_person_charge' => $this->extra_person_charge,
            'tenant' => $this->whenLoaded('tenant', function() {
                return new TenantResource($this->tenant);
            }),
            'rooms' => $this->whenLoaded('rooms', function() {
                return RoomResource::collection($this->rooms);
            }),
            'rooms_count' => $this->whenCounted('rooms'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}