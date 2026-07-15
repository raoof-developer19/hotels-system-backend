<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 year', 'now');
        $endDate = (clone $startDate)->modify('+1 year');
        
        return [
            'tenant_id' => Tenant::factory(),
            'plan_name' => $this->faker->randomElement(['Basic', 'Standard', 'Premium', 'Enterprise']),
            'price' => $this->faker->randomFloat(2, 29, 299),
            'billing_cycle' => $this->faker->randomElement(['monthly', 'quarterly', 'yearly']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $this->faker->randomElement(['active', 'expired', 'cancelled', 'pending']),
            'cancelled_at' => $this->faker->optional(0.2)->dateTimeBetween('now', '+6 months'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}