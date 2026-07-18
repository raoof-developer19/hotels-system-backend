<?php

namespace App\Services\RoomType;

use App\Models\RoomType;
use App\Services\BaseService;
use Illuminate\Support\Str;

class CreateRoomTypeService extends BaseService
{
    public function execute(array $data): RoomType
    {
        $this->beginTransaction();

        try {
            $roomType = RoomType::create([
                'tenant_id' => $data['tenant_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name'] . '-' . uniqid()),
                'description' => $data['description'] ?? null,
                'capacity' => $data['capacity'],
                'base_price_per_night' => $data['base_price_per_night'],
                'extra_person_charge' => $data['extra_person_charge'] ?? 0,
            ]);

            $this->commitTransaction();

            return $roomType;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}