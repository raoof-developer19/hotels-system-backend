<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::create([
            'company_name' => 'Luxury Hotels Inc',
            'subdomain' => 'luxury-hotels',
            'email' => 'admin@luxuryhotels.com',
            'phone' => '+1234567890',
            'address' => '123 Main Street',
            'city' => 'New York',
            'country' => 'USA',
            'tax_number' => 'TAX-123456',
            'logo' => null,
            'status' => 'active',
            'trial_ends_at' => now()->addDays(30),
            'subscription_ends_at' => now()->addYear(),
            'hotel_name' => 'Luxury Grand Hotel',
            'max_rooms' => 100,
            'max_users' => 20,
            'settings' => [
                'timezone' => 'America/New_York',
                'currency' => 'USD',
                'date_format' => 'Y-m-d',
                'time_format' => 'H:i'
            ]
        ]);

        Tenant::factory(5)->create();
    }
}