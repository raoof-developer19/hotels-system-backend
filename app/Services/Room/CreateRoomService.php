<?php

namespace App\Services\Room;

use App\Models\Room;
use App\Services\BaseService;

class CreateRoomService extends BaseService
{
    public function execute(array $data): Room
    {
        $this->beginTransaction();

        try {
            $room = Room::create([
                'tenant_id' => $data['tenant_id'],
                'hotel_id' => $data['hotel_id'],
                'room_type_id' => $data['room_type_id'],
                'room_number' => $data['room_number'],
                'floor' => $data['floor'],
                'is_available' => $data['is_available'] ?? true,
                'is_clean' => $data['is_clean'] ?? true,
                'notes' => $data['notes'] ?? null,
            ]);

            if (isset($data['amenities']) && is_array($data['amenities'])) {
                $room->amenities()->attach($data['amenities']);
            }

            $this->commitTransaction();

            return $room->load('amenities');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}