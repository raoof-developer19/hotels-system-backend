<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Services\BaseService;

class CheckInService extends BaseService
{
    public function execute(Booking $booking): Booking
    {
        $this->beginTransaction();

        try {
            if (!in_array($booking->status, ['pending', 'confirmed'])) {
                throw new \Exception('Booking cannot be checked in');
            }

            $booking->update([
                'status' => 'checked_in',
            ]);

            $this->commitTransaction();

            return $booking->load(['guest', 'bookingRooms.room']);
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}