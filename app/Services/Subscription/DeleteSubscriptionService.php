<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Services\BaseService;

class DeleteSubscriptionService extends BaseService
{
    public function execute(Subscription $subscription): bool
    {
        $this->beginTransaction();

        try {
            $result = $subscription->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}