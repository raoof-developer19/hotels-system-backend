<?php

namespace Tests\Unit\Services\Hotel;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Services\Hotel\UpdateHotelService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateHotelServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateHotelService $service;
    private Tenant $tenant;
    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateHotelService::class);
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_update_hotel()
    {
        $data = [
            'name' => 'Updated Grand Hotel',
            'phone' => '+9876543210',
            'is_active' => false,
        ];

        $hotel = $this->service->execute($this->hotel, $data);

        $this->assertEquals('Updated Grand Hotel', $hotel->name);
        $this->assertEquals('+9876543210', $hotel->phone);
        $this->assertFalse($hotel->is_active);
        $this->assertDatabaseHas('hotels', [
            'id' => $this->hotel->id,
            'name' => 'Updated Grand Hotel',
        ]);
    }

    public function test_updates_only_provided_fields()
    {
        $originalName = $this->hotel->name;
        $originalEmail = $this->hotel->email;

        $data = ['phone' => '+9876543210'];

        $hotel = $this->service->execute($this->hotel, $data);

        $this->assertEquals($originalName, $hotel->name);
        $this->assertEquals($originalEmail, $hotel->email);
        $this->assertEquals('+9876543210', $hotel->phone);
    }
}