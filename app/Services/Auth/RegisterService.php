<?php

namespace App\Services\Auth;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Hotel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterService extends BaseService
{
    public function execute(array $data): array
    {
        $this->beginTransaction();

        try {
            $tenant = Tenant::create([
                'company_name' => $data['company_name'],
                'subdomain' => $data['subdomain'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => 'pending',
                'trial_ends_at' => now()->addDays(30),
                'hotel_name' => $data['hotel_name'],
                'max_rooms' => 50,
                'max_users' => 5,
            ]);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'tenant_id' => $tenant->id,
                'role' => 'admin',
                'is_active' => true,
            ]);

            Hotel::create([
                'tenant_id' => $tenant->id,
                'name' => $data['hotel_name'],
                'address' => $data['address'] ?? '',
                'city' => $data['city'] ?? '',
                'state' => $data['state'] ?? '',
                'country' => $data['country'] ?? '',
                'postal_code' => $data['postal_code'] ?? '',
                'phone' => $data['phone'] ?? '',
                'email' => $data['email'],
                'is_active' => true,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            $this->commitTransaction();

            return [
                'user' => $user,
                'token' => $token
            ];
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}