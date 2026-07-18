<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Booking $booking;
    private Payment $payment;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->booking = Booking::factory()->create([
            'tenant_id' => $this->tenant->id,
            'final_price' => 500.00,
        ]);
        $this->payment = Payment::factory()->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_user_can_list_payments()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Payment::factory(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->getJson('/api/payments', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_payment()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/payments', [
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'payment_method' => 'cash',
            'notes' => 'Payment at check-in',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'transaction_id',
                    'amount',
                    'status'
                ]
            ]);

        $this->assertDatabaseHas('payments', [
            'booking_id' => $this->booking->id,
            'amount' => 100.00,
            'payment_method' => 'cash',
        ]);
    }

    public function test_user_can_view_payment()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/payments/' . $this->payment->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'transaction_id',
                    'amount',
                    'status'
                ]
            ]);
    }

    public function test_user_can_update_payment()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/payments/' . $this->payment->id, [
            'status' => 'completed',
            'notes' => 'Payment confirmed',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Payment updated successfully'
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $this->payment->id,
            'status' => 'completed',
        ]);
    }

    public function test_user_can_delete_payment()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/payments/' . $this->payment->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Payment deleted successfully'
            ]);

        $this->assertDatabaseMissing('payments', [
            'id' => $this->payment->id,
        ]);
    }

    public function test_user_can_process_payment()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/payments/' . $this->payment->id . '/process', [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Payment processed successfully'
            ]);

        $this->assertDatabaseHas('payments', [
            'id' => $this->payment->id,
            'status' => 'completed',
        ]);
        $this->assertNotNull($this->payment->fresh()->paid_at);
    }

    public function test_user_can_get_booking_payments()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Payment::factory(2)->create([
            'tenant_id' => $this->tenant->id,
            'booking_id' => $this->booking->id,
        ]);

        $response = $this->getJson('/api/payments/booking/' . $this->booking->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }
}