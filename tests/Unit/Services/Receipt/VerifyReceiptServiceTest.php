<?php

namespace Tests\Unit\Services\Receipt;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Models\Receipt;
use App\Services\Receipt\VerifyReceiptService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VerifyReceiptServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private VerifyReceiptService $service;
    private Tenant $tenant;
    private Subscription $subscription;
    private Receipt $receipt;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(VerifyReceiptService::class);
        $this->tenant = Tenant::factory()->create([
            'status' => 'pending',
            'subscription_ends_at' => null,
        ]);
        $this->subscription = Subscription::factory()->create([
            'tenant_id' => $this->tenant->id,
            'status' => 'pending',
            'end_date' => now()->addYear(),
        ]);
        $this->receipt = Receipt::factory()->create([
            'tenant_id' => $this->tenant->id,
            'subscription_id' => $this->subscription->id,
            'status' => 'pending',
            'verified_at' => null,
        ]);
    }

    public function test_can_verify_receipt()
    {
        $data = [
            'status' => 'verified',
            'admin_notes' => 'Payment confirmed',
        ];

        $receipt = $this->service->execute($this->receipt, $data);

        $this->assertEquals('verified', $receipt->status);
        $this->assertNotNull($receipt->verified_at);
        $this->assertEquals('Payment confirmed', $receipt->admin_notes);
        $this->assertDatabaseHas('receipts', [
            'id' => $this->receipt->id,
            'status' => 'verified',
        ]);
    }

    public function test_can_reject_receipt()
    {
        $data = [
            'status' => 'rejected',
            'admin_notes' => 'Invalid payment proof',
        ];

        $receipt = $this->service->execute($this->receipt, $data);

        $this->assertEquals('rejected', $receipt->status);
        $this->assertNull($receipt->verified_at);
        $this->assertEquals('Invalid payment proof', $receipt->admin_notes);
    }

    public function test_activates_subscription_when_receipt_verified()
    {
        $data = ['status' => 'verified'];

        $this->service->execute($this->receipt, $data);

        $this->subscription->refresh();
        $this->assertEquals('active', $this->subscription->status);
    }

    public function test_activates_tenant_when_receipt_verified()
    {
        $data = ['status' => 'verified'];

        $this->service->execute($this->receipt, $data);

        $this->tenant->refresh();
        $this->assertEquals('active', $this->tenant->status);
        $this->assertEquals(
            $this->subscription->end_date->toDateString(),
            $this->tenant->subscription_ends_at->toDateString()
        );
    }

    public function test_does_not_activate_subscription_when_receipt_rejected()
    {
        $data = ['status' => 'rejected'];

        $this->service->execute($this->receipt, $data);

        $this->subscription->refresh();
        $this->assertEquals('pending', $this->subscription->status);
        $this->tenant->refresh();
        $this->assertEquals('pending', $this->tenant->status);
    }

    public function test_updates_admin_notes_when_verifying()
    {
        $data = [
            'status' => 'verified',
            'admin_notes' => 'Approved by finance team',
        ];

        $receipt = $this->service->execute($this->receipt, $data);

        $this->assertEquals('Approved by finance team', $receipt->admin_notes);
    }
}