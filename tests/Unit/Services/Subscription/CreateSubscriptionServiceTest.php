<?php

namespace Tests\Unit\Services\Subscription;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Services\Subscription\CreateSubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateSubscriptionServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateSubscriptionService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateSubscriptionService::class);
        $this->tenant = Tenant::factory()->create();
    }

    public function test_can_create_monthly_subscription()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Premium',
            'price' => 99.00,
            'billing_cycle' => 'monthly',
            'start_date' => now()->toDateString(),
            'status' => 'pending',
            'notes' => 'Test subscription',
        ];

        $subscription = $this->service->execute($data);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Premium',
            'price' => 99.00,
            'billing_cycle' => 'monthly',
            'status' => 'pending',
        ]);
        $this->assertEquals(now()->addMonth()->toDateString(), $subscription->end_date->toDateString());
    }

    public function test_can_create_yearly_subscription()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Enterprise',
            'price' => 299.00,
            'billing_cycle' => 'yearly',
            'status' => 'pending',
        ];

        $subscription = $this->service->execute($data);

        $this->assertEquals('yearly', $subscription->billing_cycle);
        $this->assertEquals(now()->addYear()->toDateString(), $subscription->end_date->toDateString());
    }

    public function test_start_date_defaults_to_now()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Basic',
            'price' => 49.00,
            'billing_cycle' => 'monthly',
        ];

        $subscription = $this->service->execute($data);

        $this->assertEquals(now()->toDateString(), $subscription->start_date->toDateString());
    }

    public function test_status_defaults_to_pending()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Basic',
            'price' => 49.00,
            'billing_cycle' => 'monthly',
        ];

        $subscription = $this->service->execute($data);

        $this->assertEquals('pending', $subscription->status);
    }
}