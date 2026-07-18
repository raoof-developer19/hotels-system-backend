<?php

namespace App\Services\Receipt;

use App\Models\Receipt;
use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;

class DeleteReceiptService extends BaseService
{
    public function execute(Receipt $receipt): bool
    {
        $this->beginTransaction();

        try {
            if ($receipt->payment_proof_path) {
                Storage::disk('public')->delete($receipt->payment_proof_path);
            }

            $result = $receipt->delete();
            $this->commitTransaction();
            return $result;
        } catch (\Exception $e) {
            $this->rollbackTransaction();
            throw $e;
        }
    }
}
