<?php

namespace App\Services\Receipt;

use App\Models\Receipt;
use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateReceiptService extends BaseService
{
    public function execute(array $data): Receipt
    {
        $this->beginTransaction();

        try {
            $path = null;
            if (isset($data['payment_proof'])) {
                $path = $data['payment_proof']->store('receipts', 'public');
            }

            $receipt = Receipt::create([
                'tenant_id' => $data['tenant_id'],
                'subscription_id' => $data['subscription_id'],
                'receipt_number' => 'RCP-' . Str::upper(Str::random(8)),
                'payment_proof_path' => $path,
                'amount' => $data['amount'],
                'bank_name' => $data['bank_name'] ?? null,
                'transaction_reference' => $data['transaction_reference'] ?? null,
                'status' => 'pending',
                'verified_at' => null,
                'admin_notes' => null,
            ]);

            $this->commitTransaction();

            return $receipt->load('tenant', 'subscription');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}