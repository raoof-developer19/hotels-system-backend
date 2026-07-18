<?php

namespace App\Services\Hotel;

use App\Models\Hotel;
use App\Services\BaseService;

class DeleteHotelService extends BaseService
{
    public function execute(Hotel $hotel): bool
    {
        $this->beginTransaction();

        try {
            $result = $hotel->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}