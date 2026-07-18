<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TenantFactory extends Factory
{
    public function definition(): array
    {
        $company = $this->faker->company();
        return [
            'company_name' => $company,
            'subdomain' => Str::slug($company) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'email' => $this->faker->unique()->companyEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'country' => $this->faker->country(),
            'tax_number' => $this->faker->optional()->numerify('TAX########'),
            'logo' => null,
            'status' => $this->faker->randomElement(['pending', 'active', 'suspended', 'expired']),
            'trial_ends_at' => $this->faker->optional()->dateTimeBetween('now', '+30 days'),
            'subscription_ends_at' => $this->faker->optional()->dateTimeBetween('+30 days', '+1 year'),
            'hotel_name' => $this->faker->company() . ' Hotel',
            'max_rooms' => $this->faker->numberBetween(10, 100),
            'max_users' => $this->faker->numberBetween(3, 20),
            'settings' => [
                'timezone' => 'UTC',
                'currency' => 'USD',
                'date_format' => 'Y-m-d',
            ],
        ];
    }
}
