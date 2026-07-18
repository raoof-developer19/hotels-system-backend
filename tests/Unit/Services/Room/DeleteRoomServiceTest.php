<?php

namespace Tests\Unit\Services\Room;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Amenity;
use App\Services\Room\DeleteRoomService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteRoomServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteRoomService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private RoomType $roomType;
    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteRoomService::class);
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '101',
        ]);
    }

    public function test_can_delete_room()
    {
        $result = $this->service->execute($this->room);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('rooms', [
            'id' => $this->room->id,
        ]);
    }

    public function test_deletes_room_amenities_on_delete()
    {
        $amenity = Amenity::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room->amenities()->attach($amenity->id);

        $this->assertDatabaseHas('room_amenities', [
            'room_id' => $this->room->id,
            'amenity_id' => $amenity->id,
        ]);

        $this->service->execute($this->room);

        $this->assertDatabaseMissing('room_amenities', [
            'room_id' => $this->room->id,
        ]);
    }
}