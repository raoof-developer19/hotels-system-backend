<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Services\BaseService;

class UpdatePaymentService extends BaseService
{
    public function execute(Payment $payment, array $data): Payment
    {
        $this->beginTransaction();

        try {
            if (isset($data['status']) && $data['status'] === 'completed') {
                $data['paid_at'] = now();
            }

            $payment->update($data);

            $this->commitTransaction();

            return $payment->load('booking');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}