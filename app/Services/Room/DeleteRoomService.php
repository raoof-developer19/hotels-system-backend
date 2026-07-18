<?php

namespace App\Services\Room;

use App\Models\Room;
use App\Services\BaseService;

class DeleteRoomService extends BaseService
{
    public function execute(Room $room): bool
    {
        $this->beginTransaction();

        try {
            $room->amenities()->detach();
            $result = $room->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}