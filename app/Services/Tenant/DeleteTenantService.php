<?php

namespace App\Services\Tenant;

use App\Models\Tenant;
use App\Services\BaseService;

class DeleteTenantService extends BaseService
{
    public function execute(Tenant $tenant): bool
    {
        $this->beginTransaction();

        try {
            $result = $tenant->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}