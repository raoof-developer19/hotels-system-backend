<?php

namespace Tests\Unit\Services\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use App\Services\Auth\LoginService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class LoginServiceTest extends TestCase
{
    use RefreshDatabase;

    private LoginService $loginService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginService = app(LoginService::class);
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $result = $this->loginService->execute([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertEquals($user->id, $result['user']->id);
    }

    public function test_login_fails_with_invalid_email()
    {
        $result = $this->loginService->execute([
            'email' => 'nonexistent@example.com',
            'password' => 'password123',
        ]);

        $this->assertArrayHasKey('error', $result);
        $this->assertEquals('Invalid credentials', $result['error']);
    }

    public function test_login_fails_with_invalid_password()
    {
        $tenant = Tenant::factory()->create();
        User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $result = $this->loginService->execute([
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertArrayHasKey('error', $result);
        $this->assertEquals('Invalid credentials', $result['error']);
    }

    public function test_login_fails_with_inactive_user()
    {
        $tenant = Tenant::factory()->create();
        User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'is_active' => false,
        ]);

        $result = $this->loginService->execute([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertArrayHasKey('error', $result);
        $this->assertEquals('Account is inactive', $result['error']);
    }
}