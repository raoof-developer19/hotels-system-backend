<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'subscription_id' => $this->subscription_id,
            'receipt_number' => $this->receipt_number,
            'payment_proof_path' => $this->payment_proof_path,
            'payment_proof_url' => $this->payment_proof_path ? asset('storage/' . $this->payment_proof_path) : null,
            'amount' => $this->amount,
            'bank_name' => $this->bank_name,
            'transaction_reference' => $this->transaction_reference,
            'status' => $this->status,
            'status_label' => $this->status ? \App\Enums\ReceiptStatus::from($this->status)->label() : null,
            'status_color' => $this->status ? \App\Enums\ReceiptStatus::from($this->status)->color() : null,
            'verified_at' => $this->verified_at?->toISOString(),
            'admin_notes' => $this->admin_notes,
            'tenant' => $this->whenLoaded('tenant', function() {
                return new TenantResource($this->tenant);
            }),
            'subscription' => $this->whenLoaded('subscription', function() {
                return new SubscriptionResource($this->subscription);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}