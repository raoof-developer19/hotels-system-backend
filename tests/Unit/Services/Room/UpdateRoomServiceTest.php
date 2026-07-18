<?php

namespace Tests\Unit\Services\Room;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Amenity;
use App\Services\Room\UpdateRoomService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateRoomServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateRoomService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private RoomType $roomType;
    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateRoomService::class);
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '101',
            'floor' => '1st',
            'is_available' => true,
            'is_clean' => true,
        ]);
    }

    public function test_can_update_room()
    {
        $data = [
            'room_number' => '201',
            'floor' => '2nd',
            'is_available' => false,
            'is_clean' => false,
            'notes' => 'Under maintenance',
        ];

        $room = $this->service->execute($this->room, $data);

        $this->assertEquals('201', $room->room_number);
        $this->assertEquals('2nd', $room->floor);
        $this->assertFalse($room->is_available);
        $this->assertFalse($room->is_clean);
        $this->assertEquals('Under maintenance', $room->notes);
        $this->assertDatabaseHas('rooms', [
            'id' => $this->room->id,
            'room_number' => '201',
        ]);
    }

    public function test_can_update_room_amenities()
    {
        $amenity1 = Amenity::factory()->create(['tenant_id' => $this->tenant->id]);
        $amenity2 = Amenity::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->room->amenities()->attach([$amenity1->id]);

        $data = [
            'amenities' => [$amenity2->id],
        ];

        $room = $this->service->execute($this->room, $data);

        $this->assertCount(1, $room->amenities);
        $this->assertEquals($amenity2->id, $room->amenities->first()->id);
    }

    public function test_updates_only_provided_fields()
    {
        $originalNumber = $this->room->room_number;
        $originalFloor = $this->room->floor;

        $data = ['is_available' => false];

        $room = $this->service->execute($this->room, $data);

        $this->assertEquals($originalNumber, $room->room_number);
        $this->assertEquals($originalFloor, $room->floor);
        $this->assertFalse($room->is_available);
    }
}
