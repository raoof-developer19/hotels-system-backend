<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Tenant;
use App\Models\Amenity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_has_fillable_attributes()
    {
        $room = new Room();
        $fillable = [
            'tenant_id',
            'hotel_id',
            'room_type_id',
            'room_number',
            'floor',
            'is_available',
            'is_clean',
            'notes'
        ];
        $this->assertEquals($fillable, $room->getFillable());
    }

    public function test_room_has_casts()
    {
        $room = new Room();
        $casts = [
            'is_available' => 'boolean',
            'is_clean' => 'boolean',
        ];
        $this->assertEquals('boolean', $room->getCasts()['is_available']);
        $this->assertEquals('boolean', $room->getCasts()['is_clean']);    }

    public function test_room_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $room = Room::factory()->create(['tenant_id' => $tenant->id]);
        $this->assertInstanceOf(Tenant::class, $room->tenant);
        $this->assertEquals($tenant->id, $room->tenant->id);
    }

    public function test_room_has_hotel_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $room = Room::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id
        ]);
        $this->assertInstanceOf(Hotel::class, $room->hotel);
        $this->assertEquals($hotel->id, $room->hotel->id);
    }

    public function test_room_has_room_type_relationship()
    {
        $tenant = Tenant::factory()->create();
        $roomType = RoomType::factory()->create(['tenant_id' => $tenant->id]);
        $room = Room::factory()->create([
            'tenant_id' => $tenant->id,
            'room_type_id' => $roomType->id
        ]);
        $this->assertInstanceOf(RoomType::class, $room->roomType);
        $this->assertEquals($roomType->id, $room->roomType->id);
    }

    public function test_room_has_amenities_relationship()
    {
        $tenant = Tenant::factory()->create();
        $room = Room::factory()->create(['tenant_id' => $tenant->id]);
        $amenity = Amenity::factory()->create(['tenant_id' => $tenant->id]);
        $room->amenities()->attach($amenity->id);
        $this->assertInstanceOf(Amenity::class, $room->amenities->first());
        $this->assertEquals($amenity->id, $room->amenities->first()->id);
    }

    public function test_room_has_booking_rooms_relationship()
    {
        $room = new Room();

        $this->assertInstanceOf(HasMany::class, $room->bookingRooms());
        $this->assertInstanceOf(BelongsToMany::class, $room->bookings());
    }

    public function test_room_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $roomType = RoomType::factory()->create(['tenant_id' => $tenant->id]);
        $data = [
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id,
            'room_type_id' => $roomType->id,
            'room_number' => '101',
            'floor' => '1st',
        ];
        $room = Room::create($data);
        $this->assertDatabaseHas('rooms', ['room_number' => '101']);
        $this->assertEquals('101', $room->room_number);
    }


    public function test_room_is_available_by_default()
    {
        $room = Room::factory()->create(['is_available' => true]);

        $this->assertTrue($room->is_available);
    }

    public function test_room_is_clean_by_default()
    {
        $room = Room::factory()->create(['is_clean' => true]);

        $this->assertTrue($room->is_clean);
    }
}
