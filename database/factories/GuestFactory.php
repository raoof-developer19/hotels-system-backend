<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->optional()->streetAddress(),
            'city' => $this->faker->optional()->city(),
            'country' => $this->faker->optional()->country(),
            'passport_number' => $this->faker->optional()->bothify('??#######'),
            'date_of_birth' => $this->faker->optional()->dateTimeBetween('-80 years', '-18 years'),
            'preferences' => $this->faker->optional()->sentence(),
            'total_stays' => $this->faker->numberBetween(0, 50),
        ];
    }
}