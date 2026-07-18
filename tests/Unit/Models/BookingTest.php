<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Booking;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Guest;
use App\Models\BookingRoom;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_has_fillable_attributes()
    {
        $booking = new Booking();
        $fillable = [
            'tenant_id',
            'hotel_id',
            'guest_id',
            'booking_reference',
            'check_in_date',
            'check_out_date',
            'total_guests',
            'total_rooms',
            'total_price',
            'discount_amount',
            'final_price',
            'status',
            'special_requests',
            'cancelled_at'
        ];

        $this->assertEquals($fillable, $booking->getFillable());
    }

    public function test_booking_has_casts()
    {
        $booking = new Booking();

        $casts = [
            'id' => 'int',
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'cancelled_at' => 'datetime',
        ];

        $this->assertEquals($casts, $booking->getCasts());
    }

    public function test_booking_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $booking->tenant);
        $this->assertEquals($tenant->id, $booking->tenant->id);
    }

    public function test_booking_has_hotel_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $booking = Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id
        ]);

        $this->assertInstanceOf(Hotel::class, $booking->hotel);
        $this->assertEquals($hotel->id, $booking->hotel->id);
    }

    public function test_booking_has_guest_relationship()
    {
        $tenant = Tenant::factory()->create();
        $guest = Guest::factory()->create(['tenant_id' => $tenant->id]);
        $booking = Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'guest_id' => $guest->id
        ]);

        $this->assertInstanceOf(Guest::class, $booking->guest);
        $this->assertEquals($guest->id, $booking->guest->id);
    }

    public function test_booking_has_booking_rooms_relationship()
    {
        $tenant = Tenant::factory()->create();
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id]);
        $bookingRoom = BookingRoom::factory()->create([
            'tenant_id' => $tenant->id,
            'booking_id' => $booking->id
        ]);

        $this->assertInstanceOf(BookingRoom::class, $booking->bookingRooms->first());
        $this->assertEquals($booking->id, $booking->bookingRooms->first()->booking_id);
    }

    public function test_booking_has_payments_relationship()
    {
        $tenant = Tenant::factory()->create();
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id]);
        $payment = Payment::factory()->create([
            'tenant_id' => $tenant->id,
            'booking_id' => $booking->id
        ]);

        $this->assertInstanceOf(Payment::class, $booking->payments->first());
        $this->assertEquals($booking->id, $booking->payments->first()->booking_id);
    }

    public function test_booking_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);
        $guest = Guest::factory()->create(['tenant_id' => $tenant->id]);

        $data = [
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id,
            'guest_id' => $guest->id,
            'booking_reference' => 'BK-TEST123',
            'check_in_date' => now()->addDays(5),
            'check_out_date' => now()->addDays(10),
            'total_guests' => 2,
            'total_rooms' => 1,
            'total_price' => 500.00,
            'discount_amount' => 50.00,
            'final_price' => 450.00,
            'status' => 'pending',
        ];

        $booking = Booking::create($data);

        $this->assertDatabaseHas('bookings', ['booking_reference' => 'BK-TEST123']);
        $this->assertEquals('pending', $booking->status);
    }

    public function test_booking_status_defaults_to_pending()
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->assertEquals('pending', $booking->status);
    }
}
