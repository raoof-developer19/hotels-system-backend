<?php

namespace Tests\Unit\Services\Subscription;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use App\Services\Subscription\DeleteSubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteSubscriptionServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteSubscriptionService $service;
    private Tenant $tenant;
    private Subscription $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteSubscriptionService::class);
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_delete_subscription()
    {
        $result = $this->service->execute($this->subscription);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('subscriptions', [
            'id' => $this->subscription->id,
        ]);
    }
}