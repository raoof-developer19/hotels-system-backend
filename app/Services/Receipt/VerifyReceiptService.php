<?php

namespace App\Services\Receipt;

use App\Models\Receipt;
use App\Models\Subscription;
use App\Services\BaseService;

class VerifyReceiptService extends BaseService
{
    public function execute(Receipt $receipt, array $data): Receipt
    {
        $this->beginTransaction();

        try {
            $receipt->update([
                'status' => $data['status'],
                'verified_at' => $data['status'] === 'verified' ? now() : null,
                'admin_notes' => $data['admin_notes'] ?? $receipt->admin_notes,
            ]);

            if ($data['status'] === 'verified') {
                $subscription = $receipt->subscription;

                if ($subscription->status !== 'active') {
                    $subscription->update([
                        'status' => 'active',
                    ]);

                    $tenant = $receipt->tenant;
                    $tenant->update([
                        'status' => 'active',
                        'subscription_ends_at' => $subscription->end_date,
                    ]);
                }
            }

            $this->commitTransaction();

            return $receipt->load('tenant', 'subscription');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}