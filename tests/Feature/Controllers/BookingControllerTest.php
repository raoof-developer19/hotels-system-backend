<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;
    private Room $room;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->room = Room::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => true,
        ]);
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'status' => 'pending',
        ]);
    }

    public function test_user_can_list_bookings()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Booking::factory(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->getJson('/api/bookings', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_booking()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/bookings', [
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'total_guests' => 2,
            'rooms' => [
                [
                    'room_id' => $this->room->id,
                    'price_per_night' => 100,
                ]
            ],
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'booking_reference',
                    'status'
                ]
            ]);

        $this->assertDatabaseHas('bookings', [
            'guest_id' => $this->guest->id,
            'status' => 'pending',
        ]);
    }

    public function test_user_can_view_booking()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/bookings/' . $this->booking->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'booking_reference',
                    'status',
                    'guest',
                    'hotel'
                ]
            ]);
    }

    public function test_user_can_cancel_booking()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $this->booking->update(['status' => 'confirmed']);

        $response = $this->postJson('/api/bookings/' . $this->booking->id . '/cancel', [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Booking cancelled successfully'
            ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_user_can_check_in_booking()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $this->booking->update(['status' => 'confirmed']);

        $response = $this->postJson('/api/bookings/' . $this->booking->id . '/check-in', [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Guest checked in successfully'
            ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => 'checked_in',
        ]);
    }

    public function test_user_can_check_out_booking()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $this->booking->update(['status' => 'checked_in']);

        $response = $this->postJson('/api/bookings/' . $this->booking->id . '/check-out', [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Guest checked out successfully'
            ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $this->booking->id,
            'status' => 'checked_out',
        ]);
    }

    public function test_user_can_get_today_bookings()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $today = now()->toDateString();
        Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'check_in_date' => $today,
            'status' => 'confirmed',
        ]);

        $response = $this->getJson('/api/bookings/today', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }
}