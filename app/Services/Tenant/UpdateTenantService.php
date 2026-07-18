<?php

namespace App\Services\Tenant;

use App\Models\Tenant;
use App\Services\BaseService;

class UpdateTenantService extends BaseService
{
    public function execute(Tenant $tenant, array $data): Tenant
    {
        $this->beginTransaction();

        try {
            $tenant->update([
                'company_name' => $data['company_name'] ?? $tenant->company_name,
                'subdomain' => $data['subdomain'] ?? $tenant->subdomain,
                'email' => $data['email'] ?? $tenant->email,
                'phone' => $data['phone'] ?? $tenant->phone,
                'address' => $data['address'] ?? $tenant->address,
                'city' => $data['city'] ?? $tenant->city,
                'country' => $data['country'] ?? $tenant->country,
                'tax_number' => $data['tax_number'] ?? $tenant->tax_number,
                'status' => $data['status'] ?? $tenant->status,
                'max_rooms' => $data['max_rooms'] ?? $tenant->max_rooms,
                'max_users' => $data['max_users'] ?? $tenant->max_users,
                'hotel_name' => $data['hotel_name'] ?? $tenant->hotel_name,
                'settings' => $data['settings'] ?? $tenant->settings,
            ]);

            $this->commitTransaction();

            return $tenant;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}