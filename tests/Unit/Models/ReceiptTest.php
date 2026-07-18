<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Receipt;
use App\Models\Tenant;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_receipt_has_fillable_attributes()
    {
        $receipt = new Receipt();
        $fillable = [
            'tenant_id', 'subscription_id', 'receipt_number',
            'payment_proof_path', 'amount', 'bank_name',
            'transaction_reference', 'status', 'verified_at', 'admin_notes'
        ];

        $this->assertEquals($fillable, $receipt->getFillable());
    }

    public function test_receipt_has_casts()
    {
        $receipt = new Receipt();

        $casts = [
            'id' => 'int',
            'verified_at' => 'datetime',
        ];

        $this->assertEquals($casts, $receipt->getCasts());
    }

    public function test_receipt_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);
        $receipt = Receipt::factory()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id
        ]);

        $this->assertInstanceOf(Tenant::class, $receipt->tenant);
        $this->assertEquals($tenant->id, $receipt->tenant->id);
    }

    public function test_receipt_has_subscription_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);
        $receipt = Receipt::factory()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id
        ]);

        $this->assertInstanceOf(Subscription::class, $receipt->subscription);
        $this->assertEquals($subscription->id, $receipt->subscription->id);
    }

    public function test_receipt_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);

        $data = [
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'receipt_number' => 'RCP-12345678',
            'payment_proof_path' => 'receipts/test.jpg',
            'amount' => 99.00,
            'status' => 'pending',
        ];

        $receipt = Receipt::create($data);

        $this->assertDatabaseHas('receipts', ['receipt_number' => 'RCP-12345678']);
        $this->assertEquals('pending', $receipt->status);
    }

    public function test_receipt_status_defaults_to_pending()
    {
        $receipt = Receipt::factory()->create();

        $this->assertEquals('pending', $receipt->status);
    }
}