<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingRoomFactory extends Factory
{
    public function definition(): array
    {
        $nights = $this->faker->numberBetween(1, 7);
        $pricePerNight = $this->faker->randomFloat(2, 50, 300);
        
        return [
            'tenant_id' => Tenant::factory(),
            'booking_id' => Booking::factory(),
            'room_id' => Room::factory(),
            'price_per_night' => $pricePerNight,
            'number_of_nights' => $nights,
            'total_price' => $pricePerNight * $nights,
        ];
    }
}