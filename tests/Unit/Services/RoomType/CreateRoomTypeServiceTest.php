<?php

namespace Tests\Unit\Services\RoomType;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\RoomType;
use App\Services\RoomType\CreateRoomTypeService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateRoomTypeServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateRoomTypeService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateRoomTypeService::class);
        $this->tenant = Tenant::factory()->create();
    }

    public function test_can_create_room_type()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'name' => 'Deluxe Suite',
            'description' => 'Spacious suite with ocean view',
            'capacity' => 4,
            'base_price_per_night' => 250.00,
            'extra_person_charge' => 25.00,
        ];

        $roomType = $this->service->execute($data);

        $this->assertDatabaseHas('room_types', [
            'id' => $roomType->id,
            'name' => 'Deluxe Suite',
            'tenant_id' => $this->tenant->id,
            'capacity' => 4,
            'base_price_per_night' => 250.00,
        ]);
        $this->assertEquals('Deluxe Suite', $roomType->name);
        $this->assertNotNull($roomType->slug);
    }

    public function test_generates_slug_from_name()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'name' => 'Presidential Suite',
            'capacity' => 6,
            'base_price_per_night' => 500.00,
        ];

        $roomType = $this->service->execute($data);

        $this->assertStringStartsWith('presidential-suite-', $roomType->slug);
    }

    public function test_extra_person_charge_defaults_to_zero()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'name' => 'Standard Room',
            'capacity' => 2,
            'base_price_per_night' => 100.00,
        ];

        $roomType = $this->service->execute($data);

        $this->assertEquals(0, $roomType->extra_person_charge);
    }
}