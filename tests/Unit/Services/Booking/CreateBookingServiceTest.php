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
use App\Services\Booking\CreateBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateBookingServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateBookingService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateBookingService::class);

        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    private function createAvailableRoom(): Room
    {
        $roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        return Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => true,
        ]);
    }

    public function test_can_create_booking()
    {
        $room = $this->createAvailableRoom();

        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'total_guests' => 2,
            'rooms' => [
                ['room_id' => $room->id, 'price_per_night' => 100]
            ],
        ];

        $booking = $this->service->execute($data);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'total_rooms' => 1,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('booking_rooms', [
            'booking_id' => $booking->id,
            'room_id' => $room->id,
            'price_per_night' => 100,
            'number_of_nights' => 5,
        ]);

        $room->refresh();
        $this->assertFalse($room->is_available);
    }

    public function test_calculates_total_price_correctly()
    {
        $room1 = $this->createAvailableRoom();
        $room2 = $this->createAvailableRoom();

        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'total_guests' => 2,
            'rooms' => [
                ['room_id' => $room1->id, 'price_per_night' => 100],
                ['room_id' => $room2->id, 'price_per_night' => 150],
            ],
            'discount_amount' => 50,
        ];

        $booking = $this->service->execute($data);

        // (100 + 150) * 5 nights - 50 discount = 1200
        $this->assertEquals(1250, $booking->total_price);
        $this->assertEquals(50, $booking->discount_amount);
        $this->assertEquals(1200, $booking->final_price);
    }

    public function test_generates_unique_booking_reference()
    {
        $room = $this->createAvailableRoom();

        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'total_guests' => 2,
            'rooms' => [
                ['room_id' => $room->id, 'price_per_night' => 100]
            ],
        ];

        $booking1 = $this->service->execute($data);

        // Create a new available room for second booking
        $room2 = $this->createAvailableRoom();
        $data['rooms'] = [['room_id' => $room2->id, 'price_per_night' => 100]];

        $booking2 = $this->service->execute($data);

        $this->assertNotEquals($booking1->booking_reference, $booking2->booking_reference);
        $this->assertStringStartsWith('BK-', $booking1->booking_reference);
    }

    public function test_throws_exception_when_room_not_available()
    {
        $room = $this->createAvailableRoom();
        $room->update(['is_available' => false]);

        $data = [
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'total_guests' => 2,
            'rooms' => [
                ['room_id' => $room->id, 'price_per_night' => 100]
            ],
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Room is not available');
        $this->service->execute($data);
    }
}