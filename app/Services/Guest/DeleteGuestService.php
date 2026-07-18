<?php

namespace App\Services\Guest;

use App\Models\Guest;
use App\Services\BaseService;

class DeleteGuestService extends BaseService
{
    public function execute(Guest $guest): bool
    {
        $this->beginTransaction();

        try {
            $result = $guest->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}