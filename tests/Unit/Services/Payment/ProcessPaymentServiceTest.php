<?php

namespace Tests\Unit\Services\Payment;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\ProcessPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProcessPaymentServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private ProcessPaymentService $service;
    private Tenant $tenant;
    private Booking $booking;
    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ProcessPaymentService::class);
        $this->tenant = Tenant::factory()->create();
        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'final_price' => 500.00,
            'status' => 'pending',
        ]);
        $this->payment = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 500.00,
            'status' => 'pending',
            'paid_at' => null,
        ]);
    }

    public function test_can_process_payment()
    {
        $payment = $this->service->execute($this->payment);

        $this->assertEquals('completed', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertDatabaseHas('payments', [
            'id' => $this->payment->id,
            'status' => 'completed',
        ]);
    }

    public function test_confirms_booking_when_full_payment_made()
    {
        $this->service->execute($this->payment);

        $this->booking->refresh();
        $this->assertEquals('confirmed', $this->booking->status);
    }

    public function test_does_not_confirm_booking_when_partial_payment_made()
    {
        $this->payment->update(['amount' => 200.00]);

        $this->service->execute($this->payment);

        $this->booking->refresh();
        $this->assertEquals('pending', $this->booking->status);
    }

    public function test_confirms_booking_when_multiple_payments_total_reaches_final_price()
    {
        // First payment of 300
        $payment1 = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 300.00,
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        // Second payment of 200 (process this one)
        $payment2 = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 200.00,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $this->service->execute($payment2);

        $this->booking->refresh();
        $this->assertEquals('confirmed', $this->booking->status);
    }
}