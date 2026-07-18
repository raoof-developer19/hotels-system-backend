<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Subscription $subscription;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->subscription = Subscription::factory()->create([
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Premium',
            'price' => 99.00,
            'billing_cycle' => 'monthly',
            'status' => 'active',
        ]);
    }

    public function test_super_admin_can_list_subscriptions()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/subscriptions', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_list_their_subscriptions()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/subscriptions', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_super_admin_can_create_subscription()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/subscriptions', [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Enterprise',
            'price' => 299.00,
            'billing_cycle' => 'yearly',
            'status' => 'pending',
            'notes' => 'Enterprise plan subscription',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'plan_name',
                    'price',
                    'billing_cycle',
                    'status'
                ]
            ]);

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Enterprise',
            'price' => 299.00,
            'billing_cycle' => 'yearly',
        ]);
    }

    public function test_non_admin_cannot_create_subscription()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/subscriptions', [
            'tenant_id' => $this->tenant->id,
            'plan_name' => 'Basic',
            'price' => 49.00,
            'billing_cycle' => 'monthly',
        ], $headers);

        $response->assertStatus(403);
    }

    public function test_user_can_view_subscription()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/subscriptions/' . $this->subscription->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'plan_name',
                    'price',
                    'billing_cycle',
                    'status'
                ]
            ]);
    }

    public function test_super_admin_can_update_subscription()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/subscriptions/' . $this->subscription->id, [
            'plan_name' => 'Premium Plus',
            'price' => 149.00,
            'notes' => 'Upgraded plan',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Subscription updated successfully'
            ]);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $this->subscription->id,
            'plan_name' => 'Premium Plus',
            'price' => 149.00,
        ]);
    }

    public function test_super_admin_can_delete_subscription()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/subscriptions/' . $this->subscription->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Subscription deleted successfully'
            ]);

        $this->assertDatabaseMissing('subscriptions', [
            'id' => $this->subscription->id,
        ]);
    }

    public function test_super_admin_can_renew_subscription()
    {
        $user = $this->createSuperAdmin();
        $headers = $this->getAuthHeaders($user);

        $this->subscription->update(['status' => 'expired']);

        $response = $this->postJson('/api/subscriptions/' . $this->subscription->id . '/renew', [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Subscription renewed successfully'
            ]);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $this->subscription->id,
            'status' => 'active',
        ]);
    }

    public function test_user_can_get_active_subscription()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/subscriptions/active', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'plan_name',
                    'status'
                ]
            ]);
    }

    public function test_user_cannot_get_active_subscription_when_none_exists()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        // Ensure no active subscription exists
        Subscription::where('tenant_id', $this->tenant->id)->delete();

        $response = $this->getJson('/api/subscriptions/active', $headers);

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'message' => 'No active subscription found'
            ]);
    }
}
