<?php

namespace Tests\Unit\Services\Tenant;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Services\Tenant\CreateTenantService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTenantServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateTenantService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateTenantService::class);
    }

    public function test_can_create_tenant()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
            'address' => '123 Test St',
            'city' => 'Test City',
            'country' => 'Test Country',
            'tax_number' => 'TAX123456',
            'status' => 'pending',
            'max_rooms' => 50,
            'max_users' => 5,
            'hotel_name' => 'Test Hotel',
        ];

        $tenant = $this->service->execute($data);

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'status' => 'pending',
        ]);
        $this->assertEquals('Test Company', $tenant->company_name);
        $this->assertNotNull($tenant->trial_ends_at);
    }

    public function test_tenant_defaults_to_pending()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
        ];

        $tenant = $this->service->execute($data);

        $this->assertEquals('pending', $tenant->status);
    }

    public function test_trial_ends_at_is_set()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
        ];

        $tenant = $this->service->execute($data);

        $this->assertNotNull($tenant->trial_ends_at);
        $this->assertEquals(now()->addDays(30)->toDateString(), $tenant->trial_ends_at->toDateString());
    }

    public function test_max_rooms_defaults_to_50()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
        ];

        $tenant = $this->service->execute($data);

        $this->assertEquals(50, $tenant->max_rooms);
    }

    public function test_max_users_defaults_to_5()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
        ];

        $tenant = $this->service->execute($data);

        $this->assertEquals(5, $tenant->max_users);
    }

    public function test_throws_exception_when_subdomain_already_exists()
    {
        Tenant::factory()->create(['subdomain' => 'test-company']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        $data = [
            'company_name' => 'Another Company',
            'subdomain' => 'test-company',
            'email' => 'another@company.com',
            'phone' => '+1234567890',
        ];

        $this->service->execute($data);
    }

    public function test_throws_exception_when_email_already_exists()
    {
        Tenant::factory()->create(['email' => 'test@company.com']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        $data = [
            'company_name' => 'Another Company',
            'subdomain' => 'another-company',
            'email' => 'test@company.com',
            'phone' => '+1234567890',
        ];

        $this->service->execute($data);
    }
}