<?php

namespace Tests\Unit\Services\Tenant;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Services\Tenant\DeleteTenantService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteTenantServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteTenantService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteTenantService::class);
        $this->tenant = Tenant::factory()->create();
    }

    public function test_can_delete_tenant()
    {
        $result = $this->service->execute($this->tenant);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('tenants', [
            'id' => $this->tenant->id,
        ]);
    }
}