<?php

namespace Tests\Unit\Services\Auth;

use Tests\TestCase;
use App\Services\Auth\RegisterService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RegisterServiceTest extends TestCase
{
    use RefreshDatabase;

    private RegisterService $registerService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->registerService = app(RegisterService::class);
    }

    public function test_user_can_register()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'hotel_name' => 'Test Hotel',
            'phone' => '+1234567890',
        ];

        $result = $this->registerService->execute($data);

        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertEquals('john@example.com', $result['user']->email);
        $this->assertEquals('admin', $result['user']->role);

        $this->assertDatabaseHas('tenants', [
            'subdomain' => 'test-company',
            'company_name' => 'Test Company',
        ]);

        $this->assertDatabaseHas('hotels', [
            'name' => 'Test Hotel',
        ]);
    }

    public function test_register_creates_tenant_with_default_values()
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'hotel_name' => 'Test Hotel',
        ];

        $result = $this->registerService->execute($data);

        $tenant = $result['user']->tenant;

        $this->assertEquals('pending', $tenant->status);
        $this->assertEquals(50, $tenant->max_rooms);
        $this->assertEquals(5, $tenant->max_users);
        $this->assertNotNull($tenant->trial_ends_at);
    }

    public function test_register_throws_exception_on_failure()
    {
        $this->expectException(\Exception::class);

        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            // Missing required fields
        ];

        $this->registerService->execute($data);
    }
}