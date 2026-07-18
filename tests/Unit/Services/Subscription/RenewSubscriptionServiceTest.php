<?php

namespace Tests\Unit\Services\Subscription;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Services\Subscription\RenewSubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RenewSubscriptionServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private RenewSubscriptionService $service;
    private Tenant $tenant;
    private Subscription $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(RenewSubscriptionService::class);
        $this->tenant = Tenant::factory()->create([
            'status' => 'expired',
        ]);
        $this->subscription = Subscription::factory()->create([
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Premium',
            'price' => 99.00,
            'billing_cycle' => 'monthly',
            'status' => 'expired',
            'start_date' => now()->subMonth(),
            'end_date' => now(),
            'cancelled_at' => now(),
        ]);
    }

    public function test_can_renew_subscription()
    {
        $subscription = $this->service->execute($this->subscription);

        $this->assertEquals('active', $subscription->status);
        $this->assertEquals(now()->toDateString(), $subscription->start_date->toDateString());
        $this->assertEquals(now()->addMonth()->toDateString(), $subscription->end_date->toDateString());
        $this->assertNull($subscription->cancelled_at);
        $this->assertDatabaseHas('subscriptions', [
            'id' => $this->subscription->id,
            'status' => 'active',
        ]);
    }

    public function test_renews_for_yearly_cycle()
    {
        $this->subscription->update(['billing_cycle' => 'yearly']);

        $subscription = $this->service->execute($this->subscription);

        $this->assertEquals(now()->addYear()->toDateString(), $subscription->end_date->toDateString());
    }

    public function test_activates_tenant_on_renewal()
    {
        $this->service->execute($this->subscription);

        $this->tenant->refresh();
        $this->assertEquals('active', $this->tenant->status);
        $this->assertEquals(
            $this->subscription->end_date->toDateString(),
            $this->tenant->subscription_ends_at->toDateString()
        );
    }
}