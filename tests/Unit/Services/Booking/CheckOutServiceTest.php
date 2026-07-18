<?php

namespace Tests\Unit\Services\Booking;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use App\Services\Booking\CheckOutService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CheckOutServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CheckOutService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;
    private Room $room;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CheckOutService::class);

        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => false,
            'is_clean' => true,
        ]);
        $this->guest = Guest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'total_stays' => 0,
        ]);

        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'status' => 'checked_in',
        ]);

        $this->booking->bookingRooms()->create([
            'tenant_id' => $this->tenant->id,
            'room_id' => $this->room->id,
            'price_per_night' => 100,
            'number_of_nights' => 5,
            'total_price' => 500,
        ]);
    }

    public function test_can_check_out_booking()
    {
        $booking = $this->service->execute($this->booking);

        $this->assertEquals('checked_out', $booking->status);
        $this->room->refresh();
        $this->assertTrue($this->room->is_available);
        $this->assertFalse($this->room->is_clean);
        $this->guest->refresh();
        $this->assertEquals(1, $this->guest->total_stays);
    }

    public function test_cannot_check_out_booking_that_is_not_checked_in()
    {
        $this->booking->update(['status' => 'confirmed']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be checked out');
        $this->service->execute($this->booking);
    }

    public function test_cannot_check_out_booking_that_is_already_checked_out()
    {
        $this->booking->update(['status' => 'checked_out']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be checked out');
        $this->service->execute($this->booking);
    }
}