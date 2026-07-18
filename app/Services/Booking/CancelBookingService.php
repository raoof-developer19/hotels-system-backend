<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Services\BaseService;

class CancelBookingService extends BaseService
{
    public function execute(Booking $booking): Booking
    {
        $this->beginTransaction();

        try {
            if (!$booking->canCancel()) {
                throw new \Exception('Booking cannot be cancelled');
            }

            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            foreach ($booking->bookingRooms as $bookingRoom) {
                $room = $bookingRoom->room;
                $room->update(['is_available' => true]);
            }

            $this->commitTransaction();

            return $booking->load(['guest', 'bookingRooms.room']);
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}