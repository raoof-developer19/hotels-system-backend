<?php

namespace App\Services\Auth;

use App\Services\BaseService;

class LogoutService extends BaseService
{
    public function execute($user): void
    {
        $token = $user->currentAccessToken();
        if ($token) {
            $token->delete();
        }
    }
}