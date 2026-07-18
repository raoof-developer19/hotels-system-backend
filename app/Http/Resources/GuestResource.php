<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'passport_number' => $this->passport_number,
            'date_of_birth' => $this->date_of_birth?->toISOString(),
            'preferences' => $this->preferences,
            'total_stays' => $this->total_stays,
            'tenant' => $this->whenLoaded('tenant', function() {
                return new TenantResource($this->tenant);
            }),
            'bookings' => $this->whenLoaded('bookings', function() {
                return BookingResource::collection($this->bookings);
            }),
            'bookings_count' => $this->whenCounted('bookings'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}