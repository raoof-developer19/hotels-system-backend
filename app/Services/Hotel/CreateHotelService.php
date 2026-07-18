<?php

namespace App\Services\Hotel;

use App\Models\Hotel;
use App\Services\BaseService;

class CreateHotelService extends BaseService
{
    public function execute(array $data): Hotel
    {
        $this->beginTransaction();

        try {
            $hotel = Hotel::create([
                'tenant_id' => $data['tenant_id'],
                'name' => $data['name'],
                'address' => $data['address'],
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => $data['country'],
                'postal_code' => $data['postal_code'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'website' => $data['website'] ?? null,
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            $this->commitTransaction();

            return $hotel;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}