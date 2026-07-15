<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Guest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $checkIn = $this->faker->dateTimeBetween('now', '+6 months');
        $checkOut = (clone $checkIn)->modify('+' . $this->faker->numberBetween(1, 7) . ' days');
        $totalRooms = $this->faker->numberBetween(1, 5);
        $pricePerNight = $this->faker->randomFloat(2, 50, 300);
        $totalPrice = $pricePerNight * $checkIn->diff($checkOut)->days * $totalRooms;
        $discount = $this->faker->optional(0.3)->randomFloat(2, 0, $totalPrice * 0.3);
        $finalPrice = $totalPrice - ($discount ?? 0);
        
        return [
            'tenant_id' => Tenant::factory(),
            'hotel_id' => Hotel::factory(),
            'guest_id' => Guest::factory(),
            'booking_reference' => 'BK-' . Str::upper(Str::random(8)),
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'total_guests' => $this->faker->numberBetween(1, 6),
            'total_rooms' => $totalRooms,
            'total_price' => $totalPrice,
            'discount_amount' => $discount ?? 0,
            'final_price' => $finalPrice,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled']),
            'special_requests' => $this->faker->optional()->paragraph(),
            'cancelled_at' => $this->faker->optional(0.1)->dateTimeBetween('now', '+30 days'),
        ];
    }
}