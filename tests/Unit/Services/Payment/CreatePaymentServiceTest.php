<?php

namespace Tests\Unit\Services\Payment;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Booking;
use App\Services\Payment\CreatePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreatePaymentServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreatePaymentService $service;
    private Tenant $tenant;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreatePaymentService::class);
        $this->tenant = Tenant::factory()->create();
        $this->booking = Booking::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_create_payment()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'payment_method' => 'cash',
            'notes' => 'Payment at check-in',
        ];

        $payment = $this->service->execute($data);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'payment_method' => 'cash',
            'status' => 'pending',
        ]);
        $this->assertEquals('pending', $payment->status);
        $this->assertStringStartsWith('TXN-', $payment->transaction_id);
    }

    public function test_payment_status_defaults_to_pending()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 50.00,
            'payment_method' => 'credit_card',
        ];

        $payment = $this->service->execute($data);

        $this->assertEquals('pending', $payment->status);
        $this->assertNull($payment->paid_at);
    }

    public function test_generates_unique_transaction_id()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'payment_method' => 'cash',
        ];

        $payment1 = $this->service->execute($data);
        $payment2 = $this->service->execute($data);

        $this->assertNotEquals($payment1->transaction_id, $payment2->transaction_id);
        $this->assertStringStartsWith('TXN-', $payment1->transaction_id);
    }
}