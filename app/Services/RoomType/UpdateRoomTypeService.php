<?php

namespace App\Services\RoomType;

use App\Models\RoomType;
use App\Services\BaseService;
use Illuminate\Support\Str;

class UpdateRoomTypeService extends BaseService
{
    public function execute(RoomType $roomType, array $data): RoomType
    {
        $this->beginTransaction();

        try {
            if (isset($data['name']) && $data['name'] !== $roomType->name) {
                $data['slug'] = Str::slug($data['name'] . '-' . uniqid());
            }

            $roomType->update($data);

            $this->commitTransaction();

            return $roomType;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}