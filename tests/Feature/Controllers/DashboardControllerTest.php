<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);

        // Create some test data
        $roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
        Room::factory(5)->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => true,
        ]);
        Room::factory(3)->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => false,
        ]);
        Guest::factory(10)->create(['tenant_id' => $this->tenant->id]);

        // Create booking with payments
        $booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'check_in_date' => now()->toDateString(),
            'status' => 'confirmed',
        ]);
        Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $booking->id,
            'status' => 'completed',
            'paid_at' => now(),
            'amount' => 500.00,
        ]);
    }

    public function test_user_can_view_dashboard()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/dashboard', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'total_rooms',
                    'available_rooms',
                    'occupied_rooms',
                    'occupancy_rate',
                    'check_ins_today',
                    'check_outs_today',
                    'total_guests',
                    'monthly_revenue',
                    'today_revenue',
                    'recent_bookings',
                    'upcoming_bookings'
                ]
            ]);
    }

    public function test_user_can_view_revenue_chart()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/dashboard/revenue-chart', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_view_occupancy_chart()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/dashboard/occupancy-chart', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_dashboard_shows_correct_stats()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/dashboard', $headers);

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertEquals(8, $data['total_rooms']);
        $this->assertEquals(5, $data['available_rooms']);
        $this->assertEquals(3, $data['occupied_rooms']);
        $this->assertEquals(37.5, $data['occupancy_rate']);
        $this->assertEquals(10, $data['total_guests']);
    }
}
