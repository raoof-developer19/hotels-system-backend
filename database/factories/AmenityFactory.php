<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class AmenityFactory extends Factory
{
    public function definition(): array
    {
        $amenities = [
            'Wi-Fi', 'TV', 'Air Conditioning', 'Mini Bar', 'Safe', 'Bathrobe',
            'Slippers', 'Hairdryer', 'Iron', 'Coffee Maker', 'Balcony', 'Sea View',
            'Pool Access', 'Gym Access', 'Spa Access', 'Restaurant', 'Room Service'
        ];
        
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $this->faker->unique()->randomElement($amenities),
            'icon' => $this->faker->optional()->randomElement([
                'fa-wifi', 'fa-tv', 'fa-snowflake', 'fa-glass', 'fa-shield',
                'fa-bath', 'fa-shoe-prints', 'fa-cut', 'fa-iron', 'fa-coffee'
            ]),
        ];
    }
}