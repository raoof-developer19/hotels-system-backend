<?php

namespace Tests\Unit\Services\Hotel;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Services\Hotel\CreateHotelService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateHotelServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateHotelService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateHotelService::class);
        $this->tenant = Tenant::factory()->create();
    }

    public function test_can_create_hotel()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'name' => 'Grand Hotel',
            'address' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10001',
            'phone' => '+1234567890',
            'email' => 'info@grandhotel.com',
            'website' => 'https://grandhotel.com',
            'description' => 'Luxury hotel in the heart of NYC',
            'is_active' => true,
        ];

        $hotel = $this->service->execute($data);

        $this->assertDatabaseHas('hotels', [
            'id' => $hotel->id,
            'name' => 'Grand Hotel',
            'tenant_id' => $this->tenant->id,
            'is_active' => true,
        ]);
        $this->assertEquals('Grand Hotel', $hotel->name);
    }

    public function test_hotel_is_active_by_default()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'name' => 'Test Hotel',
            'address' => '123 Test St',
            'city' => 'Test City',
            'state' => 'TS',
            'country' => 'Test Country',
            'postal_code' => '12345',
            'phone' => '+1234567890',
            'email' => 'test@hotel.com',
        ];

        $hotel = $this->service->execute($data);

        $this->assertTrue($hotel->is_active);
    }

    public function test_throws_exception_when_tenant_does_not_exist()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        $data = [
            'tenant_id' => 99999,
            'name' => 'Test Hotel',
            'address' => '123 Test St',
            'city' => 'Test City',
            'state' => 'TS',
            'country' => 'Test Country',
            'postal_code' => '12345',
            'phone' => '+1234567890',
            'email' => 'test@hotel.com',
        ];

        $this->service->execute($data);
    }
}