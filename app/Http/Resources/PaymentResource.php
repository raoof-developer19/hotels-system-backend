<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'booking_id' => $this->booking_id,
            'transaction_id' => $this->transaction_id,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->payment_method ? \App\Enums\PaymentMethod::from($this->payment_method)->label() : null,
            'payment_method_icon' => $this->payment_method ? \App\Enums\PaymentMethod::from($this->payment_method)->icon() : null,
            'status' => $this->status,
            'status_label' => $this->status ? \App\Enums\PaymentStatus::from($this->status)->label() : null,
            'status_color' => $this->status ? \App\Enums\PaymentStatus::from($this->status)->color() : null,
            'paid_at' => $this->paid_at?->toISOString(),
            'notes' => $this->notes,
            'booking' => $this->whenLoaded('booking', function() {
                return new BookingResource($this->booking);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}