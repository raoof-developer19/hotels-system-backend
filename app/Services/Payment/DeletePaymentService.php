<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Services\BaseService;

class DeletePaymentService extends BaseService
{
    public function execute(Payment $payment): bool
    {
        $this->beginTransaction();

        try {
            $result = $payment->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}