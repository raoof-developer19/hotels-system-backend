<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Services\BaseService;
use App\Enums\BillingCycle;

class RenewSubscriptionService extends BaseService
{
    public function execute(Subscription $subscription): Subscription
    {
        $this->beginTransaction();

        try {
            $billingCycle = BillingCycle::from($subscription->billing_cycle);
            $newEndDate = now()->addMonths($billingCycle->months());

            $subscription->update([
                'start_date' => now(),
                'end_date' => $newEndDate,
                'status' => 'active',
                'cancelled_at' => null,
            ]);

            $tenant = $subscription->tenant;
            $tenant->update([
                'status' => 'active',
                'subscription_ends_at' => $newEndDate,
            ]);

            $this->commitTransaction();

            return $subscription->load('tenant');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}