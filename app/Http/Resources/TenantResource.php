<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'subdomain' => $this->subdomain,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'tax_number' => $this->tax_number,
            'logo' => $this->logo,
            'status' => $this->status,
            'status_label' => $this->status ? \App\Enums\TenantStatus::from($this->status)->label() : null,
            'status_color' => $this->status ? \App\Enums\TenantStatus::from($this->status)->color() : null,
            'trial_ends_at' => $this->trial_ends_at?->toISOString(),
            'subscription_ends_at' => $this->subscription_ends_at?->toISOString(),
            'hotel_name' => $this->hotel_name,
            'max_rooms' => $this->max_rooms,
            'max_users' => $this->max_users,
            'settings' => $this->settings,
            'hotel' => $this->whenLoaded('hotel', function() {
                return new HotelResource($this->hotel);
            }),
            'users' => $this->whenLoaded('users', function() {
                return UserResource::collection($this->users);
            }),
            'subscriptions' => $this->whenLoaded('subscriptions', function() {
                return SubscriptionResource::collection($this->subscriptions);
            }),
            'active_subscription' => $this->whenLoaded('activeSubscription', function() {
                return new SubscriptionResource($this->activeSubscription);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}