<?php

namespace Tests\Unit\Services\Subscription;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Services\Subscription\UpdateSubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateSubscriptionServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateSubscriptionService $service;
    private Tenant $tenant;
    private Subscription $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateSubscriptionService::class);
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create([
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Basic',
            'price' => 49.00,
            'billing_cycle' => 'monthly',
            'status' => 'pending',
        ]);
    }

    public function test_can_update_subscription()
    {
        $data = [
            'plan_name' => 'Premium',
            'price' => 99.00,
            'notes' => 'Upgraded plan',
        ];

        $subscription = $this->service->execute($this->subscription, $data);

        $this->assertEquals('Premium', $subscription->plan_name);
        $this->assertEquals(99.00, $subscription->price);
        $this->assertEquals('Upgraded plan', $subscription->notes);
        $this->assertDatabaseHas('subscriptions', [
            'id' => $this->subscription->id,
            'plan_name' => 'Premium',
        ]);
    }

    public function test_can_update_billing_cycle()
    {
        $data = ['billing_cycle' => 'yearly'];

        $subscription = $this->service->execute($this->subscription, $data);

        $this->assertEquals('yearly', $subscription->billing_cycle);
        $this->assertEquals(
            ($this->subscription->start_date ?? now())->addYear()->toDateString(),
            $subscription->end_date->toDateString()
        );
    }

    public function test_cancels_subscription_and_expires_tenant()
    {
        $data = ['status' => 'cancelled'];

        $subscription = $this->service->execute($this->subscription, $data);

        $this->assertEquals('cancelled', $subscription->status);
        $this->assertNotNull($subscription->cancelled_at);

        $this->tenant->refresh();
        $this->assertEquals('expired', $this->tenant->status);
    }

    public function test_updates_only_provided_fields()
    {
        $originalPlan = $this->subscription->plan_name;
        $originalPrice = $this->subscription->price;

        $data = ['notes' => 'Updated notes'];

        $subscription = $this->service->execute($this->subscription, $data);

        $this->assertEquals($originalPlan, $subscription->plan_name);
        $this->assertEquals($originalPrice, $subscription->price);
        $this->assertEquals('Updated notes', $subscription->notes);
    }
}