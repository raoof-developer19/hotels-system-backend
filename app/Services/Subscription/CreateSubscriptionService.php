<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Models\Tenant;
use App\Services\BaseService;
use App\Enums\BillingCycle;
use Carbon\Carbon;

class CreateSubscriptionService extends BaseService
{
    public function execute(array $data): Subscription
    {
        $this->beginTransaction();

        try {
            $startDate = isset($data['start_date'])
                ? Carbon::parse($data['start_date'])
                : now();
            $billingCycle = BillingCycle::from($data['billing_cycle']);
            $endDate = $startDate->copy()->addMonths($billingCycle->months());

            $subscription = Subscription::create([
                'tenant_id' => $data['tenant_id'],
                'plan_name' => $data['plan_name'],
                'price' => $data['price'],
                'billing_cycle' => $data['billing_cycle'],
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $data['status'] ?? 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->commitTransaction();

            return $subscription->load('tenant');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}