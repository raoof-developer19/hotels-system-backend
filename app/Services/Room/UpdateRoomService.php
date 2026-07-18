<?php

namespace App\Services\Room;

use App\Models\Room;
use App\Services\BaseService;

class UpdateRoomService extends BaseService
{
    public function execute(Room $room, array $data): Room
    {
        $this->beginTransaction();

        try {
            $room->update([
                'hotel_id' => $data['hotel_id'] ?? $room->hotel_id,
                'room_type_id' => $data['room_type_id'] ?? $room->room_type_id,
                'room_number' => $data['room_number'] ?? $room->room_number,
                'floor' => $data['floor'] ?? $room->floor,
                'is_available' => $data['is_available'] ?? $room->is_available,
                'is_clean' => $data['is_clean'] ?? $room->is_clean,
                'notes' => $data['notes'] ?? $room->notes,
            ]);

            if (isset($data['amenities'])) {
                $room->amenities()->sync($data['amenities']);
            }

            $this->commitTransaction();

            return $room->load('amenities');
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}