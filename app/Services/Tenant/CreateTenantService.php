<?php

namespace App\Services\Tenant;

use App\Models\Tenant;
use App\Services\BaseService;

class CreateTenantService extends BaseService
{
    public function execute(array $data): Tenant
    {
        $this->beginTransaction();

        try {
            $tenant = Tenant::create([
                'company_name' => $data['company_name'],
                'subdomain' => $data['subdomain'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'tax_number' => $data['tax_number'] ?? null,
                'status' => $data['status'] ?? 'pending',
                'max_rooms' => $data['max_rooms'] ?? 50,
                'max_users' => $data['max_users'] ?? 5,
                'hotel_name' => $data['hotel_name'] ?? null,
                'trial_ends_at' => now()->addDays(30),
            ]);

            $this->commitTransaction();

            return $tenant;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}