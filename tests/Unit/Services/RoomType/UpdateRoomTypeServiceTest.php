<?php

namespace Tests\Unit\Services\RoomType;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\RoomType;
use App\Services\RoomType\UpdateRoomTypeService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateRoomTypeServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateRoomTypeService $service;
    private Tenant $tenant;
    private RoomType $roomType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateRoomTypeService::class);
        $this->tenant = Tenant::factory()->create();
        $this->roomType = RoomType::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Standard Room',
            'slug' => 'standard-room',
            'capacity' => 2,
            'base_price_per_night' => 100.00,
            'extra_person_charge' => 0,
        ]);
    }

    public function test_can_update_room_type()
    {
        $data = [
            'name' => 'Superior Room',
            'capacity' => 3,
            'base_price_per_night' => 150.00,
            'extra_person_charge' => 20.00,
        ];

        $roomType = $this->service->execute($this->roomType, $data);

        $this->assertEquals('Superior Room', $roomType->name);
        $this->assertEquals(3, $roomType->capacity);
        $this->assertEquals(150.00, $roomType->base_price_per_night);
        $this->assertEquals(20.00, $roomType->extra_person_charge);
        $this->assertDatabaseHas('room_types', [
            'id' => $this->roomType->id,
            'name' => 'Superior Room',
        ]);
    }

    public function test_updates_slug_when_name_changes()
    {
        $oldSlug = $this->roomType->slug;

        $data = ['name' => 'Executive Suite'];

        $roomType = $this->service->execute($this->roomType, $data);

        $this->assertNotEquals($oldSlug, $roomType->slug);
        $this->assertStringStartsWith('executive-suite-', $roomType->slug);
    }

    public function test_updates_only_provided_fields()
    {
        $originalName = $this->roomType->name;
        $originalSlug = $this->roomType->slug;

        $data = ['capacity' => 4];

        $roomType = $this->service->execute($this->roomType, $data);

        $this->assertEquals($originalName, $roomType->name);
        $this->assertEquals($originalSlug, $roomType->slug);
        $this->assertEquals(4, $roomType->capacity);
    }
}