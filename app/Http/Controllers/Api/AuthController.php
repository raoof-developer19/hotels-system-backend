<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Services\Auth\LoginService;
use App\Services\Auth\RegisterService;
use App\Services\Auth\LogoutService;

class AuthController extends ApiController
{
    public function __construct(
        private LoginService $loginService,
        private RegisterService $registerService,
        private LogoutService $logoutService
    ) {}

    public function login(LoginRequest $request)
    {
        $result = $this->loginService->execute($request->validated());

        if (isset($result['error'])) {
            return $this->error($result['error'], 401);
        }

        return $this->success(
            new AuthResource($result),
            'Login successful'
        );
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->registerService->execute($request->validated());

        return $this->success(
            new AuthResource($result),
            'Registration successful'
        );
    }

    public function logout()
    {
        $this->logoutService->execute(auth()->user());

        return $this->success(null, 'Logout successful');
    }

    public function user()
    {
        return $this->success(
            new UserResource(auth()->user()->load('tenant')),
            'User retrieved successfully'
        );
    }
}