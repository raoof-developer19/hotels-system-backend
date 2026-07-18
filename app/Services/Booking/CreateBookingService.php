<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\BookingRoom;
use App\Models\Room;
use App\Services\BaseService;
use Carbon\Carbon;

class CreateBookingService extends BaseService
{
    public function execute(array $data): Booking
    {
        $this->beginTransaction();

        try {
            // Check if all rooms are available
            foreach ($data['rooms'] as $roomData) {
                $room = Room::find($roomData['room_id']);
                if (!$room || !$room->is_available) {
                    throw new \Exception('Room is not available');
                }
            }

            $checkIn = Carbon::parse($data['check_in_date']);
            $checkOut = Carbon::parse($data['check_out_date']);

            $nights = $this->calculateNights($checkIn, $checkOut);
            $totalPrice = 0;

            foreach ($data['rooms'] as $roomData) {
                $totalPrice += $this->calculateTotalPrice(
                    $roomData['price_per_night'],
                    $nights
                );
            }

            $finalPrice = $totalPrice - ($data['discount_amount'] ?? 0);

            $booking = Booking::create([
                'tenant_id' => $data['tenant_id'],
                'hotel_id' => $data['hotel_id'],
                'guest_id' => $data['guest_id'],
                'booking_reference' => $this->generateUniqueReference('BK', Booking::class, 'booking_reference'),
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'total_guests' => $data['total_guests'],
                'total_rooms' => count($data['rooms']),
                'total_price' => $totalPrice,
                'discount_amount' => $data['discount_amount'] ?? 0,
                'final_price' => $finalPrice,
                'status' => 'pending',
                'special_requests' => $data['special_requests'] ?? null,
            ]);

            foreach ($data['rooms'] as $roomData) {
                BookingRoom::create([
                    'tenant_id' => $data['tenant_id'],
                    'booking_id' => $booking->id,
                    'room_id' => $roomData['room_id'],
                    'price_per_night' => $roomData['price_per_night'],
                    'number_of_nights' => $nights,
                    'total_price' => $this->calculateTotalPrice(
                        $roomData['price_per_night'],
                        $nights
                    ),
                ]);

                $room = Room::find($roomData['room_id']);
                $room->update(['is_available' => false]);
            }

            $this->commitTransaction();

            return $booking->load(['guest', 'bookingRooms.room', 'hotel']);
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}