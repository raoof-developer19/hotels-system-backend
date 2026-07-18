<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Services\BaseService;
use App\Enums\BillingCycle;
use Carbon\Carbon;

class UpdateSubscriptionService extends BaseService
{
    public function execute(Subscription $subscription, array $data): Subscription
    {
        $this->beginTransaction();

        try {
            if (isset($data['billing_cycle'])) {
                $billingCycle = BillingCycle::from($data['billing_cycle']);
                $startDate = $subscription->start_date ?? now();
                $data['end_date'] = $startDate->copy()->addMonths($billingCycle->months());
            }

            if (isset($data['status']) && $data['status'] === 'cancelled') {
                $data['cancelled_at'] = now();

                $tenant = $subscription->tenant;
                $tenant->update([
                    'status' => 'expired',
                ]);
            }

            $subscription->update($data);

            $this->commitTransaction();

            return $subscription->load('tenant');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}