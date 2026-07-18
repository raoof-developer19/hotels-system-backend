<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::where('subdomain', 'luxury-hotels')->first();

        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@system.com',
            'password' => Hash::make('password'),
            'tenant_id' => null,
            'phone' => '+1234567890',
            'role' => 'super_admin',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Hotel Admin',
            'email' => 'admin@luxuryhotels.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'phone' => '+1234567891',
            'role' => 'admin',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@luxuryhotels.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'phone' => '+1234567892',
            'role' => 'manager',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Receptionist User',
            'email' => 'receptionist@luxuryhotels.com',
            'password' => Hash::make('password'),
            'tenant_id' => $tenant->id,
            'phone' => '+1234567893',
            'role' => 'receptionist',
            'is_active' => true
        ]);

        User::factory(15)->create();
    }
}