<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\Booking;
use App\Services\BaseService;
use Illuminate\Support\Str;

class CreatePaymentService extends BaseService
{
    public function execute(array $data): Payment
    {
        $this->beginTransaction();

        try {
            $payment = Payment::create([
                'tenant_id' => $data['tenant_id'],
                'booking_id' => $data['booking_id'],
                'transaction_id' => 'TXN-' . Str::upper(Str::random(10)),
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'paid_at' => null,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->commitTransaction();

            return $payment->load('booking');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}