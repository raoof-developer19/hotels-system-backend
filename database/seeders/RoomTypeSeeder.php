<?php

namespace Database\Seeders;

use App\Models\RoomType;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'luxury-hotels')->first();

        $roomTypes = [
            ['name' => 'Standard', 'capacity' => 2, 'base_price_per_night' => 150],
            ['name' => 'Deluxe', 'capacity' => 3, 'base_price_per_night' => 250],
            ['name' => 'Superior', 'capacity' => 3, 'base_price_per_night' => 350],
            ['name' => 'Executive', 'capacity' => 4, 'base_price_per_night' => 450],
            ['name' => 'Presidential', 'capacity' => 6, 'base_price_per_night' => 800],
            ['name' => 'Family Suite', 'capacity' => 5, 'base_price_per_night' => 400],
            ['name' => 'Honeymoon Suite', 'capacity' => 2, 'base_price_per_night' => 500],
        ];

        foreach ($roomTypes as $type) {
            RoomType::create([
                'tenant_id' => $tenant->id,
                'name' => $type['name'],
                'slug' => Str::slug($type['name']),
                'description' => ucfirst($type['name']) . ' room with premium amenities.',
                'capacity' => $type['capacity'],
                'base_price_per_night' => $type['base_price_per_night'],
                'extra_person_charge' => 25
            ]);
        }

        RoomType::factory(10)->create();
    }
}