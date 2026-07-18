<?php

namespace Tests\Unit\Services\Tenant;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Services\Tenant\UpdateTenantService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateTenantServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateTenantService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateTenantService::class);
        $this->tenant = Tenant::factory()->create([
            'company_name' => 'Original Company',
            'subdomain' => 'original-company',
            'email' => 'original@company.com',
            'status' => 'pending',
            'max_rooms' => 50,
            'max_users' => 5,
        ]);
    }

    public function test_can_update_tenant()
    {
        $data = [
            'company_name' => 'Updated Company',
            'email' => 'updated@company.com',
            'status' => 'active',
            'max_rooms' => 100,
            'max_users' => 10,
        ];

        $tenant = $this->service->execute($this->tenant, $data);

        $this->assertEquals('Updated Company', $tenant->company_name);
        $this->assertEquals('updated@company.com', $tenant->email);
        $this->assertEquals('active', $tenant->status);
        $this->assertEquals(100, $tenant->max_rooms);
        $this->assertEquals(10, $tenant->max_users);
        $this->assertDatabaseHas('tenants', [
            'id' => $this->tenant->id,
            'company_name' => 'Updated Company',
        ]);
    }

    public function test_can_update_settings()
    {
        $data = [
            'settings' => [
                'timezone' => 'America/New_York',
                'currency' => 'EUR',
                'date_format' => 'd/m/Y',
            ]
        ];

        $tenant = $this->service->execute($this->tenant, $data);

        $this->assertIsArray($tenant->settings);
        $this->assertEquals('America/New_York', $tenant->settings['timezone']);
        $this->assertEquals('EUR', $tenant->settings['currency']);
    }

    public function test_updates_only_provided_fields()
    {
        $originalName = $this->tenant->company_name;
        $originalEmail = $this->tenant->email;

        $data = ['max_rooms' => 75];

        $tenant = $this->service->execute($this->tenant, $data);

        $this->assertEquals($originalName, $tenant->company_name);
        $this->assertEquals($originalEmail, $tenant->email);
        $this->assertEquals(75, $tenant->max_rooms);
    }

    public function test_throws_exception_when_subdomain_already_exists()
    {
        Tenant::factory()->create(['subdomain' => 'existing-company']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        $data = ['subdomain' => 'existing-company'];
        $this->service->execute($this->tenant, $data);
    }
}