<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'plan_name' => $this->plan_name,
            'price' => $this->price,
            'billing_cycle' => $this->billing_cycle,
            'billing_cycle_label' => $this->billing_cycle ? \App\Enums\BillingCycle::from($this->billing_cycle)->label() : null,
            'start_date' => $this->start_date?->toISOString(),
            'end_date' => $this->end_date?->toISOString(),
            'status' => $this->status,
            'status_label' => $this->status ? \App\Enums\SubscriptionStatus::from($this->status)->label() : null,
            'status_color' => $this->status ? \App\Enums\SubscriptionStatus::from($this->status)->color() : null,
            'cancelled_at' => $this->cancelled_at?->toISOString(),
            'notes' => $this->notes,
            'tenant' => $this->whenLoaded('tenant', function() {
                return new TenantResource($this->tenant);
            }),
            'receipts' => $this->whenLoaded('receipts', function() {
                return ReceiptResource::collection($this->receipts);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}