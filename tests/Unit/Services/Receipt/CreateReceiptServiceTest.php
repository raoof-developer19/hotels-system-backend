<?php

namespace Tests\Unit\Services\Receipt;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Services\Receipt\CreateReceiptService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreateReceiptServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateReceiptService $service;
    private Tenant $tenant;
    private Subscription $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateReceiptService::class);
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create(['tenant_id' => $this->tenant->id]);
        Storage::fake('public');
    }

    public function test_can_create_receipt()
    {
        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $data = [
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
            'bank_name' => 'Test Bank',
            'transaction_reference' => 'TXN-123456',
        ];

        $receipt = $this->service->execute($data);

        $this->assertDatabaseHas('receipts', [
            'id' => $receipt->id,
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'amount' => 99.00,
            'bank_name' => 'Test Bank',
            'transaction_reference' => 'TXN-123456',
            'status' => 'pending',
        ]);
        $this->assertStringStartsWith('RCP-', $receipt->receipt_number);
        $this->assertNotNull($receipt->payment_proof_path);
    }

    public function test_receipt_status_defaults_to_pending()
    {
        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $data = [
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
        ];

        $receipt = $this->service->execute($data);

        $this->assertEquals('pending', $receipt->status);
        $this->assertNull($receipt->verified_at);
    }

    public function test_stores_payment_proof_file()
    {
        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $data = [
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
        ];

        $receipt = $this->service->execute($data);

        Storage::disk('public')->assertExists($receipt->payment_proof_path);
    }

    public function test_can_create_receipt_without_bank_details()
    {
        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $data = [
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
        ];

        $receipt = $this->service->execute($data);

        $this->assertNull($receipt->bank_name);
        $this->assertNull($receipt->transaction_reference);
    }

    public function test_generates_unique_receipt_number()
    {
        $file = UploadedFile::fake()->create('receipt.pdf', 100);

        $data = [
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'payment_proof' => $file,
            'amount' => 99.00,
        ];

        $receipt1 = $this->service->execute($data);
        $receipt2 = $this->service->execute($data);

        $this->assertNotEquals($receipt1->receipt_number, $receipt2->receipt_number);
        $this->assertStringStartsWith('RCP-', $receipt1->receipt_number);
    }
}