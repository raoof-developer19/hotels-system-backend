<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Services\BaseService;

class CheckOutService extends BaseService
{
    public function execute(Booking $booking): Booking
    {
        $this->beginTransaction();

        try {
            if (!$booking->canCheckOut()) {
                throw new \Exception('Booking cannot be checked out');
            }

            $booking->update([
                'status' => 'checked_out',
            ]);

            foreach ($booking->bookingRooms as $bookingRoom) {
                $room = $bookingRoom->room;
                $room->update([
                    'is_available' => true,
                    'is_clean' => false,
                ]);
            }

            $guest = $booking->guest;
            $guest->update([
                'total_stays' => $guest->total_stays + 1,
            ]);

            $this->commitTransaction();

            return $booking->load(['guest', 'bookingRooms.room']);
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}