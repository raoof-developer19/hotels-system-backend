<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\RoomType;
use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoomTypeTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_type_has_fillable_attributes()
    {
        $roomType = new RoomType();
        $fillable = [
            'tenant_id', 'name', 'slug', 'description',
            'capacity', 'base_price_per_night', 'extra_person_charge'
        ];

        $this->assertEquals($fillable, $roomType->getFillable());
    }

    public function test_room_type_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $roomType = RoomType::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $roomType->tenant);
        $this->assertEquals($tenant->id, $roomType->tenant->id);
    }

    public function test_room_type_has_rooms_relationship()
    {
        $tenant = Tenant::factory()->create();
        $roomType = RoomType::factory()->create(['tenant_id' => $tenant->id]);
        $room = Room::factory()->create([
            'tenant_id' => $tenant->id,
            'room_type_id' => $roomType->id
        ]);

        $this->assertInstanceOf(Room::class, $roomType->rooms->first());
        $this->assertEquals($roomType->id, $roomType->rooms->first()->room_type_id);
    }

    public function test_room_type_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $data = [
            'tenant_id' => $tenant->id,
            'name' => 'Deluxe Suite',
            'slug' => 'deluxe-suite',
            'capacity' => 4,
            'base_price_per_night' => 250.00,
            'extra_person_charge' => 25.00,
        ];

        $roomType = RoomType::create($data);

        $this->assertDatabaseHas('room_types', ['name' => 'Deluxe Suite']);
        $this->assertEquals('Deluxe Suite', $roomType->name);
    }
}