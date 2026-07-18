<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Services\BaseService;
use Carbon\Carbon;

class UpdateBookingService extends BaseService
{
    public function execute(Booking $booking, array $data): Booking
    {
        $this->beginTransaction();

        try {
            if (isset($data['status']) && $data['status'] === 'cancelled') {
                $data['cancelled_at'] = now();

                // Restore room availability
                foreach ($booking->bookingRooms as $bookingRoom) {
                    $room = $bookingRoom->room;
                    if ($room) {
                        $room->update(['is_available' => true]);
                    }
                }
            }

            if (isset($data['check_in_date']) && isset($data['check_out_date'])) {
                $checkIn = Carbon::parse($data['check_in_date']);
                $checkOut = Carbon::parse($data['check_out_date']);
                $nights = $this->calculateNights($checkIn, $checkOut);
                $totalPrice = 0;

                foreach ($booking->bookingRooms as $bookingRoom) {
                    $totalPrice += $this->calculateTotalPrice(
                        $bookingRoom->price_per_night,
                        $nights
                    );
                }

                $data['total_price'] = $totalPrice;
                $data['final_price'] = $totalPrice - ($data['discount_amount'] ?? $booking->discount_amount);
            }

            $booking->update($data);

            $this->commitTransaction();

            return $booking->load(['guest', 'bookingRooms.room', 'hotel']);
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}