<?php

namespace App\Services\Guest;

use App\Models\Guest;
use App\Services\BaseService;

class UpdateGuestService extends BaseService
{
    public function execute(Guest $guest, array $data): Guest
    {
        $this->beginTransaction();

        try {
            $guest->update([
                'first_name' => $data['first_name'] ?? $guest->first_name,
                'last_name' => $data['last_name'] ?? $guest->last_name,
                'email' => $data['email'] ?? $guest->email,
                'phone' => $data['phone'] ?? $guest->phone,
                'address' => $data['address'] ?? $guest->address,
                'city' => $data['city'] ?? $guest->city,
                'country' => $data['country'] ?? $guest->country,
                'passport_number' => $data['passport_number'] ?? $guest->passport_number,
                'date_of_birth' => $data['date_of_birth'] ?? $guest->date_of_birth,
                'preferences' => $data['preferences'] ?? $guest->preferences,
            ]);

            $this->commitTransaction();

            return $guest;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}