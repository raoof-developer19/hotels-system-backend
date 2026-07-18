<?php

namespace App\Services\Guest;

use App\Models\Guest;
use App\Services\BaseService;

class CreateGuestService extends BaseService
{
    public function execute(array $data): Guest
    {
        $this->beginTransaction();

        try {
            $guest = Guest::create([
                'tenant_id' => $data['tenant_id'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'passport_number' => $data['passport_number'] ?? null,
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'preferences' => $data['preferences'] ?? null,
                'total_stays' => 0,
            ]);

            $this->commitTransaction();

            return $guest;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}