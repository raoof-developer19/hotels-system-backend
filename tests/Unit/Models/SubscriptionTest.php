<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_has_fillable_attributes()
    {
        $subscription = new Subscription();
        $fillable = [
            'tenant_id', 'plan_name', 'price', 'billing_cycle',
            'start_date', 'end_date', 'status', 'cancelled_at', 'notes'
        ];

        $this->assertEquals($fillable, $subscription->getFillable());
    }

    public function test_subscription_has_casts()
    {
        $subscription = new Subscription();

        $casts = [
            'id' => 'int',
            'start_date' => 'date',
            'end_date' => 'date',
            'cancelled_at' => 'datetime',
        ];

        $this->assertEquals($casts, $subscription->getCasts());
    }

    public function test_subscription_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $subscription->tenant);
        $this->assertEquals($tenant->id, $subscription->tenant->id);
    }

    public function test_subscription_has_receipts_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);
        $receipt = Receipt::factory()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id
        ]);

        $this->assertInstanceOf(Receipt::class, $subscription->receipts->first());
        $this->assertEquals($subscription->id, $subscription->receipts->first()->subscription_id);
    }

    public function test_subscription_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $data = [
            'tenant_id' => $tenant->id,
            'plan_name' => 'Premium',
            'price' => 99.00,
            'billing_cycle' => 'monthly',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ];

        $subscription = Subscription::create($data);

        $this->assertDatabaseHas('subscriptions', ['plan_name' => 'Premium']);
        $this->assertEquals('Premium', $subscription->plan_name);
    }
}