<?php

namespace App\Services\Hotel;

use App\Models\Hotel;
use App\Services\BaseService;

class UpdateHotelService extends BaseService
{
    public function execute(Hotel $hotel, array $data): Hotel
    {
        $this->beginTransaction();

        try {
            $hotel->update([
                'name' => $data['name'] ?? $hotel->name,
                'address' => $data['address'] ?? $hotel->address,
                'city' => $data['city'] ?? $hotel->city,
                'state' => $data['state'] ?? $hotel->state,
                'country' => $data['country'] ?? $hotel->country,
                'postal_code' => $data['postal_code'] ?? $hotel->postal_code,
                'phone' => $data['phone'] ?? $hotel->phone,
                'email' => $data['email'] ?? $hotel->email,
                'website' => $data['website'] ?? $hotel->website,
                'description' => $data['description'] ?? $hotel->description,
                'is_active' => $data['is_active'] ?? $hotel->is_active,
            ]);

            $this->commitTransaction();

            return $hotel;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}