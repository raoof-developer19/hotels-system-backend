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
use App\Services\Booking\CancelBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CancelBookingServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CancelBookingService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;
    private Room $room;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CancelBookingService::class);

        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => false,
        ]);
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'status' => 'confirmed',
        ]);

        $this->booking->bookingRooms()->create([
            'tenant_id' => $this->tenant->id,
            'room_id' => $this->room->id,
            'price_per_night' => 100,
            'number_of_nights' => 5,
            'total_price' => 500,
        ]);
    }

    public function test_can_cancel_booking()
    {
        $booking = $this->service->execute($this->booking);

        $this->assertEquals('cancelled', $booking->status);
        $this->assertNotNull($booking->cancelled_at);
        $this->room->refresh();
        $this->assertTrue($this->room->is_available);
    }

    public function test_cannot_cancel_booking_that_is_already_cancelled()
    {
        $this->booking->update(['status' => 'cancelled']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be cancelled');
        $this->service->execute($this->booking);
    }

    public function test_cannot_cancel_booking_that_is_checked_in()
    {
        $this->booking->update(['status' => 'checked_in']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be cancelled');
        $this->service->execute($this->booking);
    }
}