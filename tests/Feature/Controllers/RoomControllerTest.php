<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoomControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Hotel $hotel;
    private RoomType $roomType;
    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'is_available' => true,
        ]);
    }

    public function test_user_can_list_rooms()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Room::factory(3)->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
        ]);

        $response = $this->getJson('/api/rooms', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_room()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/rooms', [
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '201',
            'floor' => '2nd',
            'is_available' => true,
            'is_clean' => true,
            'notes' => 'Corner room',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'room_number',
                    'floor'
                ]
            ]);

        $this->assertDatabaseHas('rooms', [
            'room_number' => '201',
            'hotel_id' => $this->hotel->id,
        ]);
    }

    public function test_user_can_view_room()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/rooms/' . $this->room->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'room_number',
                    'floor'
                ]
            ]);
    }

    public function test_user_can_update_room()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/rooms/' . $this->room->id, [
            'room_number' => '301',
            'floor' => '3rd',
            'is_available' => false,
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Room updated successfully'
            ]);

        $this->assertDatabaseHas('rooms', [
            'id' => $this->room->id,
            'room_number' => '301',
            'is_available' => false,
        ]);
    }

    public function test_user_can_delete_room()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/rooms/' . $this->room->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Room deleted successfully'
            ]);

        $this->assertDatabaseMissing('rooms', [
            'id' => $this->room->id,
        ]);
    }

    public function test_user_can_get_available_rooms()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'is_available' => false,
        ]);

        $response = $this->getJson('/api/rooms/available', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }
}