<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'booking_id' => Booking::factory(),
            'transaction_id' => 'TXN-' . $this->faker->unique()->bothify('##########'),
            'amount' => $this->faker->randomFloat(2, 50, 1000),
            'payment_method' => $this->faker->randomElement(['cash', 'credit_card', 'debit_card', 'bank_transfer', 'mobile_payment']),
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed', 'refunded']),
            'paid_at' => $this->faker->optional(0.8)->dateTimeBetween('-30 days', 'now'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}