<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'hotel_id' => $this->hotel_id,
            'room_type_id' => $this->room_type_id,
            'room_number' => $this->room_number,
            'floor' => $this->floor,
            'is_available' => $this->is_available,
            'is_clean' => $this->is_clean,
            'notes' => $this->notes,
            'hotel' => $this->whenLoaded('hotel', function() {
                return new HotelResource($this->hotel);
            }),
            'room_type' => $this->whenLoaded('roomType', function() {
                return new RoomTypeResource($this->roomType);
            }),
            'amenities' => $this->whenLoaded('amenities', function() {
                return AmenityResource::collection($this->amenities);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}