<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Hotel;
use App\Models\Tenant;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HotelTest extends TestCase
{
    use RefreshDatabase;

    public function test_hotel_has_fillable_attributes()
    {
        $hotel = new Hotel();
        $fillable = [
            'tenant_id',
            'name',
            'address',
            'city',
            'state',
            'country',
            'postal_code',
            'phone',
            'email',
            'website',
            'description',
            'logo',
            'is_active'
        ];

        $this->assertEquals($fillable, $hotel->getFillable());
    }

    public function test_hotel_has_casts()
    {
        $hotel = new \App\Models\Hotel();

        $casts = [
            'id'        => 'int',           // Laravel adds this
            'is_active' => 'boolean',
        ];

        $this->assertEquals($casts, $hotel->getCasts());
    }

    public function test_hotel_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $hotel->tenant);
        $this->assertEquals($tenant->id, $hotel->tenant->id);
    }

    public function test_hotel_has_rooms_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $room = Room::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id
        ]);

        $this->assertInstanceOf(Room::class, $hotel->rooms->first());
        $this->assertEquals($hotel->id, $hotel->rooms->first()->hotel_id);
    }

    public function test_hotel_has_bookings_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $booking = Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id
        ]);

        $this->assertInstanceOf(Booking::class, $hotel->bookings->first());
        $this->assertEquals($hotel->id, $hotel->bookings->first()->hotel_id);
    }

    public function test_hotel_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $data = [
            'tenant_id' => $tenant->id,
            'name' => 'Grand Hotel',
            'address' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10001',
            'phone' => '+1234567890',
            'email' => 'info@grandhotel.com',
        ];

        $hotel = Hotel::create($data);

        $this->assertDatabaseHas('hotels', ['name' => 'Grand Hotel']);
        $this->assertEquals('Grand Hotel', $hotel->name);
    }

    public function test_hotel_is_active_by_default()
    {
        $hotel = Hotel::factory()->create();

        $this->assertTrue($hotel->is_active);
    }
}
