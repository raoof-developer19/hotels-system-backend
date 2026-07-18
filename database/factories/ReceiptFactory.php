<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReceiptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'subscription_id' => Subscription::factory(),
            'receipt_number' => 'RCP-' . $this->faker->unique()->bothify('########'),
            'payment_proof_path' => 'receipts/' . $this->faker->uuid() . '.jpg',
            'amount' => $this->faker->randomFloat(2, 50, 500),
            'bank_name' => $this->faker->optional()->company(),
            'transaction_reference' => $this->faker->optional()->bothify('TXN-####-####'),
            'status' => 'pending',
            'verified_at' => null,
            'admin_notes' => null,
        ];
    }
}