<?php

namespace Tests\Unit\Services\Payment;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\Payment\DeletePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeletePaymentServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeletePaymentService $service;
    private Tenant $tenant;
    private Booking $booking;
    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeletePaymentService::class);
        $this->tenant = Tenant::factory()->create();
        $this->booking = Booking::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->payment = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
        ]);
    }

    public function test_can_delete_payment()
    {
        $result = $this->service->execute($this->payment);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('payments', [
            'id' => $this->payment->id,
        ]);
    }
}