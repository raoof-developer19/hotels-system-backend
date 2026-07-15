<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'hotel_id' => Hotel::factory(),
            'room_type_id' => RoomType::factory(),
            'room_number' => $this->faker->unique()->bothify('##-###'),
            'floor' => $this->faker->randomElement(['Ground', '1st', '2nd', '3rd', '4th', '5th']),
            'is_available' => $this->faker->boolean(80),
            'is_clean' => $this->faker->boolean(90),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}