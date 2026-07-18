<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TenantControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create([
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'status' => 'pending',
        ]);
    }

    public function test_super_admin_can_list_tenants()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        Tenant::factory(3)->create();

        $response = $this->getJson('/api/tenants', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_non_admin_cannot_list_tenants()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/tenants', $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_create_tenant()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/tenants', [
            'company_name' => 'New Company',
            'subdomain' => 'new-company',
            'email' => 'new@company.com',
            'phone' => '+1234567890',
            'address' => '456 New St',
            'city' => 'Los Angeles',
            'country' => 'USA',
            'tax_number' => 'TAX987654',
            'status' => 'pending',
            'max_rooms' => 100,
            'max_users' => 10,
            'hotel_name' => 'New Hotel',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'company_name',
                    'subdomain',
                    'email',
                    'status'
                ]
            ]);

        $this->assertDatabaseHas('tenants', [
            'company_name' => 'New Company',
            'subdomain' => 'new-company',
            'email' => 'new@company.com',
        ]);
    }

    public function test_non_admin_cannot_create_tenant()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/tenants', [
            'company_name' => 'New Company',
            'subdomain' => 'new-company',
            'email' => 'new@company.com',
            'phone' => '+1234567890',
        ], $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_view_tenant()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/tenants/' . $this->tenant->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'company_name',
                    'subdomain',
                    'email',
                    'status',
                    'hotel'
                ]
            ]);
    }

    public function test_non_admin_cannot_view_tenant()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/tenants/' . $this->tenant->id, $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_update_tenant()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/tenants/' . $this->tenant->id, [
            'company_name' => 'Updated Company',
            'status' => 'active',
            'max_rooms' => 150,
            'max_users' => 15,
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Tenant updated successfully'
            ]);

        $this->assertDatabaseHas('tenants', [
            'id' => $this->tenant->id,
            'company_name' => 'Updated Company',
            'status' => 'active',
            'max_rooms' => 150,
            'max_users' => 15,
        ]);
    }

    public function test_non_admin_cannot_update_tenant()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/tenants/' . $this->tenant->id, [
            'company_name' => 'Updated Company',
        ], $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_delete_tenant()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/tenants/' . $this->tenant->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Tenant deleted successfully'
            ]);

        $this->assertDatabaseMissing('tenants', [
            'id' => $this->tenant->id,
        ]);
    }

    public function test_non_admin_cannot_delete_tenant()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/tenants/' . $this->tenant->id, [], $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_update_tenant_settings()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/tenants/' . $this->tenant->id, [
            'settings' => [
                'timezone' => 'Europe/London',
                'currency' => 'GBP',
                'date_format' => 'd/m/Y',
            ]
        ], $headers);

        $response->assertStatus(200);

        $this->tenant->refresh();
        $this->assertEquals('Europe/London', $this->tenant->settings['timezone']);
        $this->assertEquals('GBP', $this->tenant->settings['currency']);
    }
}