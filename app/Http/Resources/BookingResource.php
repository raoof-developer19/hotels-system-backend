<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'hotel_id' => $this->hotel_id,
            'guest_id' => $this->guest_id,
            'booking_reference' => $this->booking_reference,
            'check_in_date' => $this->check_in_date?->toISOString(),
            'check_out_date' => $this->check_out_date?->toISOString(),
            'total_guests' => $this->total_guests,
            'total_rooms' => $this->total_rooms,
            'total_price' => $this->total_price,
            'discount_amount' => $this->discount_amount,
            'final_price' => $this->final_price,
            'status' => $this->status,
            'status_label' => $this->status ? \App\Enums\BookingStatus::from($this->status)->label() : null,
            'status_color' => $this->status ? \App\Enums\BookingStatus::from($this->status)->color() : null,
            'special_requests' => $this->special_requests,
            'cancelled_at' => $this->cancelled_at?->toISOString(),
            'hotel' => $this->whenLoaded('hotel', function() {
                return new HotelResource($this->hotel);
            }),
            'guest' => $this->whenLoaded('guest', function() {
                return new GuestResource($this->guest);
            }),
            'booking_rooms' => $this->whenLoaded('bookingRooms', function() {
                return BookingRoomResource::collection($this->bookingRooms);
            }),
            'payments' => $this->whenLoaded('payments', function() {
                return PaymentResource::collection($this->payments);
            }),
            'nights' => $this->check_in_date && $this->check_out_date
                ? $this->check_in_date->diffInDays($this->check_out_date)
                : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}