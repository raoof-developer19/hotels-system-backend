<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoomTypeControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private RoomType $roomType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->roomType = RoomType::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Standard Room',
            'capacity' => 2,
            'base_price_per_night' => 100.00,
        ]);
    }

    public function test_user_can_list_room_types()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        RoomType::factory(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->getJson('/api/room-types', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_room_type()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/room-types', [
            'name' => 'Deluxe Suite',
            'description' => 'Spacious suite with ocean view',
            'capacity' => 4,
            'base_price_per_night' => 250.00,
            'extra_person_charge' => 25.00,
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'name',
                    'slug',
                    'capacity',
                    'base_price_per_night'
                ]
            ]);

        $this->assertDatabaseHas('room_types', [
            'name' => 'Deluxe Suite',
            'tenant_id' => $this->tenant->id,
            'capacity' => 4,
            'base_price_per_night' => 250.00,
        ]);
    }

    public function test_user_can_view_room_type()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/room-types/' . $this->roomType->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'name',
                    'slug',
                    'capacity',
                    'base_price_per_night'
                ]
            ]);
    }

    public function test_user_can_update_room_type()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/room-types/' . $this->roomType->id, [
            'name' => 'Superior Room',
            'capacity' => 3,
            'base_price_per_night' => 150.00,
            'extra_person_charge' => 20.00,
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Room type updated successfully'
            ]);

        $this->assertDatabaseHas('room_types', [
            'id' => $this->roomType->id,
            'name' => 'Superior Room',
            'capacity' => 3,
            'base_price_per_night' => 150.00,
        ]);
    }

    public function test_user_can_delete_room_type()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/room-types/' . $this->roomType->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Room type deleted successfully'
            ]);

        $this->assertDatabaseMissing('room_types', [
            'id' => $this->roomType->id,
        ]);
    }

    public function test_user_cannot_view_room_type_from_different_tenant()
    {
        $otherTenant = Tenant::factory()->create();
        $user = $this->createUser(['tenant_id' => $otherTenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/room-types/' . $this->roomType->id, $headers);

        $response->assertStatus(403);
    }

    public function test_room_type_creates_slug_automatically()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/room-types', [
            'name' => 'Executive Suite',
            'capacity' => 4,
            'base_price_per_night' => 300.00,
        ], $headers);

        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertNotNull($data['slug']);
        $this->assertStringStartsWith('executive-suite-', $data['slug']);
    }
}
