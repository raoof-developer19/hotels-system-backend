<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\Booking;
use App\Services\BaseService;

class ProcessPaymentService extends BaseService
{
    public function execute(Payment $payment): Payment
    {
        $this->beginTransaction();

        try {
            $payment->update([
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            $booking = $payment->booking;
            $totalPaid = $booking->payments()
                ->where('status', 'completed')
                ->sum('amount');

            if ($totalPaid >= $booking->final_price) {
                $booking->update([
                    'status' => 'confirmed',
                ]);
            }

            $this->commitTransaction();

            return $payment->load('booking');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}