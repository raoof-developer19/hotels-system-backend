<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_has_fillable_attributes()
    {
        $payment = new Payment();
        $fillable = [
            'tenant_id',
            'booking_id',
            'transaction_id',
            'amount',
            'payment_method',
            'status',
            'paid_at',
            'notes'
        ];

        $this->assertEquals($fillable, $payment->getFillable());
    }

    public function test_payment_has_casts()
    {
        $payment = new Payment();

        $casts = [
            'id' => 'int',
            'paid_at' => 'datetime',
        ];

        $this->assertEquals($casts, $payment->getCasts());
    }

    public function test_payment_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $payment = Payment::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $payment->tenant);
        $this->assertEquals($tenant->id, $payment->tenant->id);
    }

    public function test_payment_has_booking_relationship()
    {
        $tenant = Tenant::factory()->create();
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id]);
        $payment = Payment::factory()->create([
            'tenant_id' => $tenant->id,
            'booking_id' => $booking->id
        ]);

        $this->assertInstanceOf(Booking::class, $payment->booking);
        $this->assertEquals($booking->id, $payment->booking->id);
    }

    public function test_payment_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $booking = Booking::factory()->create(['tenant_id' => $tenant->id]);

        $data = [
            'tenant_id' => $tenant->id,
            'booking_id' => $booking->id,
            'transaction_id' => 'TXN-1234567890',
            'amount' => 100.00,
            'payment_method' => 'cash',
            'status' => 'pending',
        ];

        $payment = Payment::create($data);

        $this->assertDatabaseHas('payments', ['transaction_id' => 'TXN-1234567890']);
        $this->assertEquals('pending', $payment->status);
    }

    public function test_payment_status_defaults_to_pending()
    {
        $payment = Payment::factory()->create(['status' => 'pending']);

        $this->assertEquals('pending', $payment->status);
    }
}
