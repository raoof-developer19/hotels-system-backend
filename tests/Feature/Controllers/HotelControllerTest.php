<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Hotel;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HotelControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_user_can_list_hotels()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Hotel::factory(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->getJson('/api/hotels', $headers);

        // Debug: dump the response if needed
        // dd($response->json());

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_hotel()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/hotels', [
            'name' => 'New Grand Hotel',
            'address' => '456 Park Ave',
            'city' => 'Los Angeles',
            'state' => 'CA',
            'country' => 'USA',
            'postal_code' => '90001',
            'phone' => '+1987654321',
            'email' => 'info@newgrand.com',
            'website' => 'https://newgrand.com',
            'description' => 'A new luxury hotel',
            'is_active' => true,
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'name',
                    'address',
                    'city'
                ]
            ]);

        $this->assertDatabaseHas('hotels', [
            'name' => 'New Grand Hotel',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_user_can_view_hotel()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/hotels/' . $this->hotel->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'name',
                    'address',
                    'city'
                ]
            ]);
    }

    public function test_user_can_update_hotel()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/hotels/' . $this->hotel->id, [
            'name' => 'Updated Hotel Name',
            'phone' => '+1122334455',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Hotel updated successfully'
            ]);

        $this->assertDatabaseHas('hotels', [
            'id' => $this->hotel->id,
            'name' => 'Updated Hotel Name',
        ]);
    }

    public function test_user_can_delete_hotel()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/hotels/' . $this->hotel->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Hotel deleted successfully'
            ]);

        $this->assertDatabaseMissing('hotels', [
            'id' => $this->hotel->id,
        ]);
    }

    public function test_user_cannot_view_hotel_from_different_tenant()
    {
        $otherTenant = Tenant::factory()->create();
        $user = $this->createUser(['tenant_id' => $otherTenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/hotels/' . $this->hotel->id, $headers);

        $response->assertStatus(403);
    }
}