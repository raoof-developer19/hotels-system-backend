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
use App\Models\BookingRoom;
use App\Services\Booking\UpdateBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateBookingServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateBookingService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;
    private Room $room;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateBookingService::class);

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
            'status' => 'pending',
            'check_in_date' => now()->addDays(5),
            'check_out_date' => now()->addDays(10),
            'total_price' => 500,
            'final_price' => 500,
        ]);

        // Create booking room
        BookingRoom::create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'room_id' => $this->room->id,
            'price_per_night' => 100,
            'number_of_nights' => 5,
            'total_price' => 500,
        ]);
    }

    // ... other tests ...

    public function test_can_update_booking_status_to_cancelled()
    {
        $data = ['status' => 'cancelled'];

        $booking = $this->service->execute($this->booking, $data);

        $this->assertEquals('cancelled', $booking->status);
        $this->assertNotNull($booking->cancelled_at);

        // Refresh room and check availability
        $this->room->refresh();
        $this->assertTrue($this->room->is_available);
    }
}