<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingRoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'booking_id' => $this->booking_id,
            'room_id' => $this->room_id,
            'price_per_night' => $this->price_per_night,
            'number_of_nights' => $this->number_of_nights,
            'total_price' => $this->total_price,
            'booking' => $this->whenLoaded('booking', function() {
                return new BookingResource($this->booking);
            }),
            'room' => $this->whenLoaded('room', function() {
                return new RoomResource($this->room);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}