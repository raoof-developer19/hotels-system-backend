<?php

namespace Tests\Unit\Services\Payment;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\UpdatePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdatePaymentServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdatePaymentService $service;
    private Tenant $tenant;
    private Booking $booking;
    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdatePaymentService::class);
        $this->tenant = Tenant::factory()->create();
        $this->booking = Booking::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->payment = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'status' => 'pending',
            'paid_at' => null,
        ]);
    }

    public function test_can_update_payment_status_to_completed()
    {
        $data = ['status' => 'completed'];

        $payment = $this->service->execute($this->payment, $data);

        $this->assertEquals('completed', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertDatabaseHas('payments', [
            'id' => $this->payment->id,
            'status' => 'completed',
        ]);
    }

    public function test_can_update_payment_status_to_failed()
    {
        $data = ['status' => 'failed'];

        $payment = $this->service->execute($this->payment, $data);

        $this->assertEquals('failed', $payment->status);
        $this->assertNull($payment->paid_at);
    }

    public function test_updates_only_provided_fields()
    {
        $originalStatus = $this->payment->status;

        $data = ['notes' => 'Updated payment notes'];

        $payment = $this->service->execute($this->payment, $data);

        $this->assertEquals($originalStatus, $payment->status);
        $this->assertEquals('Updated payment notes', $payment->notes);
    }
}