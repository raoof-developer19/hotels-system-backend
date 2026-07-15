<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RoomTypeFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->randomElement([
            'Standard', 'Deluxe', 'Superior', 'Executive', 'Presidential',
            'Family Suite', 'Honeymoon Suite', 'Junior Suite'
        ]);
        
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $name,
            'slug' => Str::slug($name . '-' . $this->faker->unique()->numberBetween(1, 100)),
            'description' => $this->faker->paragraph(),
            'capacity' => $this->faker->numberBetween(1, 6),
            'base_price_per_night' => $this->faker->randomFloat(2, 50, 500),
            'extra_person_charge' => $this->faker->randomFloat(2, 10, 50),
        ];
    }
}