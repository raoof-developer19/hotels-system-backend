<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReceiptControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Subscription $subscription;
    private Receipt $receipt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create(['tenant_id' => $this->tenant->id]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('receipt.pdf', 100);
        $path = $file->store('receipts', 'public');

        $this->receipt = Receipt::factory()->create([
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof_path' => $path,
            'status' => 'pending',
        ]);
    }

    public function test_user_can_list_receipts()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/receipts', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_receipt()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $response = $this->postJson('/api/receipts', [
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
            'bank_name' => 'Test Bank',
            'transaction_reference' => 'TXN-123456',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'receipt_number',
                    'status'
                ]
            ]);
    }

    public function test_user_can_view_receipt()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/receipts/' . $this->receipt->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'receipt_number',
                    'amount',
                    'status'
                ]
            ]);
    }

    public function test_super_admin_can_verify_receipt()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/receipts/' . $this->receipt->id . '/verify', [
            'status' => 'verified',
            'admin_notes' => 'Payment confirmed',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Receipt verified successfully'
            ]);

        $this->assertDatabaseHas('receipts', [
            'id' => $this->receipt->id,
            'status' => 'verified',
        ]);
    }

    public function test_non_admin_cannot_verify_receipt()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/receipts/' . $this->receipt->id . '/verify', [
            'status' => 'verified',
        ], $headers);

        $response->assertStatus(403);
    }

    public function test_super_admin_can_view_pending_receipts()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/receipts/pending', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }
}
