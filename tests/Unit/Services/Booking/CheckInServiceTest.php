<?php

namespace Tests\Unit\Services\Booking;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Guest;
use App\Models\Booking;
use App\Services\Booking\CheckInService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CheckInServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CheckInService $service;
    private Tenant $tenant;
    private Hotel $hotel;
    private Guest $guest;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CheckInService::class);

        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);

        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'hotel_id' => $this->hotel->id,
            'guest_id' => $this->guest->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_can_check_in_booking()
    {
        $booking = $this->service->execute($this->booking);

        $this->assertEquals('checked_in', $booking->status);
    }

    public function test_can_check_in_pending_booking()
    {
        $this->booking->update(['status' => 'pending']);

        $booking = $this->service->execute($this->booking);

        $this->assertEquals('checked_in', $booking->status);
    }

    public function test_cannot_check_in_booking_that_is_already_checked_in()
    {
        $this->booking->update(['status' => 'checked_in']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be checked in');
        $this->service->execute($this->booking);
    }

    public function test_cannot_check_in_booking_that_is_cancelled()
    {
        $this->booking->update(['status' => 'cancelled']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be checked in');
        $this->service->execute($this->booking);
    }

    public function test_cannot_check_in_booking_that_is_checked_out()
    {
        $this->booking->update(['status' => 'checked_out']);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Booking cannot be checked in');
        $this->service->execute($this->booking);
    }
}