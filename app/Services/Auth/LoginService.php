<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginService extends BaseService
{
    public function execute(array $data): array
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return ['error' => 'Invalid credentials'];
        }

        if (!$user->is_active) {
            return ['error' => 'Account is inactive'];
        }

        $token = $user->createToken($data['device_name'] ?? 'auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }
}