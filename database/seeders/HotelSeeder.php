<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'luxury-hotels')->first();

        Hotel::create([
            'tenant_id' => $tenant->id,
            'name' => 'Luxury Grand Hotel',
            'address' => '123 Main Street',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10001',
            'phone' => '+1234567890',
            'email' => 'info@luxurygrand.com',
            'website' => 'https://www.luxurygrand.com',
            'description' => 'Experience luxury at its finest in the heart of New York City.',
            'logo' => null,
            'is_active' => true
        ]);

        Hotel::factory(10)->create();
    }
}