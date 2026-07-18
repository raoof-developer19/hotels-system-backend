<?php

namespace App\Services\RoomType;

use App\Models\RoomType;
use App\Services\BaseService;

class DeleteRoomTypeService extends BaseService
{
    public function execute(RoomType $roomType): bool
    {
        $this->beginTransaction();

        try {
            $result = $roomType->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}