<?php

namespace Tests\Unit\Services\Room;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Amenity;
use App\Services\Room\CreateRoomService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;

class CreateRoomServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateRoomService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private RoomType $roomType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateRoomService::class);
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_create_room()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '101',
            'floor' => '1st',
            'is_available' => true,
            'is_clean' => true,
            'notes' => 'Corner room with view',
        ];

        $room = $this->service->execute($data);

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'room_number' => '101',
            'hotel_id' => $this->hotel->id,
            'is_available' => true,
            'is_clean' => true,
        ]);
        $this->assertEquals('101', $room->room_number);
    }

    public function test_room_is_available_by_default()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '102',
            'floor' => '1st',
        ];

        $room = $this->service->execute($data);

        $this->assertTrue($room->is_available);
        $this->assertTrue($room->is_clean);
    }

    public function test_can_create_room_with_amenities()
    {
        $amenity1 = Amenity::factory()->create(['tenant_id' => $this->tenant->id]);
        $amenity2 = Amenity::factory()->create(['tenant_id' => $this->tenant->id]);

        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '103',
            'floor' => '2nd',
            'amenities' => [$amenity1->id, $amenity2->id],
        ];

        $room = $this->service->execute($data);

        $this->assertCount(2, $room->amenities);
        $this->assertDatabaseHas('room_amenities', [
            'room_id' => $room->id,
            'amenity_id' => $amenity1->id,
        ]);
    }

    public function test_throws_exception_when_room_number_already_exists()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $this->roomType->id,
            'room_number' => '101',
            'floor' => '1st',
        ];

        $this->service->execute($data);

        $this->expectException(\Exception::class);
        $this->service->execute($data);
    }
}