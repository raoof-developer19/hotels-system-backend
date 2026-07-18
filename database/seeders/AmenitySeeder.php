<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'luxury-hotels')->first();

        $amenities = [
            ['name' => 'Wi-Fi', 'icon' => 'fa-wifi'],
            ['name' => 'TV', 'icon' => 'fa-tv'],
            ['name' => 'Air Conditioning', 'icon' => 'fa-snowflake'],
            ['name' => 'Mini Bar', 'icon' => 'fa-glass'],
            ['name' => 'Safe', 'icon' => 'fa-shield'],
            ['name' => 'Bathrobe', 'icon' => 'fa-bath'],
            ['name' => 'Slippers', 'icon' => 'fa-shoe-prints'],
            ['name' => 'Hairdryer', 'icon' => 'fa-cut'],
            ['name' => 'Iron', 'icon' => 'fa-iron'],
            ['name' => 'Coffee Maker', 'icon' => 'fa-coffee'],
            ['name' => 'Balcony', 'icon' => 'fa-umbrella'],
            ['name' => 'Sea View', 'icon' => 'fa-water'],
            ['name' => 'Pool Access', 'icon' => 'fa-swimming-pool'],
            ['name' => 'Gym Access', 'icon' => 'fa-dumbbell'],
            ['name' => 'Spa Access', 'icon' => 'fa-spa'],
            ['name' => 'Restaurant', 'icon' => 'fa-utensils'],
            ['name' => 'Room Service', 'icon' => 'fa-concierge-bell'],
        ];

        foreach ($amenities as $amenity) {
            Amenity::create([
                'tenant_id' => $tenant->id,
                'name' => $amenity['name'],
                'icon' => $amenity['icon']
            ]);
        }

        Amenity::factory(10)->create();
    }
}