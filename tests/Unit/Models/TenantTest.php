<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Hotel;
use App\Models\Subscription;
use App\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_has_fillable_attributes()
    {
        $tenant = new Tenant();
        $fillable = [
            'company_name',
            'subdomain',
            'email',
            'phone',
            'address',
            'city',
            'country',
            'tax_number',
            'logo',
            'status',
            'trial_ends_at',
            'subscription_ends_at',
            'hotel_name',
            'max_rooms',
            'max_users',
            'settings'
        ];

        $this->assertEquals($fillable, $tenant->getFillable());
    }

    public function test_tenant_has_casts()
    {
        $tenant = new Tenant();

        $casts = [
            'id' => 'int',                    // ← Add this
            'settings' => 'array',
            'trial_ends_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
        ];

        $this->assertEquals($casts, $tenant->getCasts());
    }

    public function test_tenant_has_users_relationship()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(User::class, $tenant->users->first());
        $this->assertEquals($tenant->id, $tenant->users->first()->tenant_id);
    }

    public function test_tenant_has_hotel_relationship()
    {
        $tenant = Tenant::factory()->create();
        $hotel = Hotel::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Hotel::class, $tenant->hotel);
        $this->assertEquals($tenant->id, $tenant->hotel->tenant_id);
    }

    public function test_tenant_has_subscriptions_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Subscription::class, $tenant->subscriptions->first());
        $this->assertEquals($tenant->id, $tenant->subscriptions->first()->tenant_id);
    }

    public function test_tenant_has_receipts_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create(['tenant_id' => $tenant->id]);
        $receipt = Receipt::factory()->create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id
        ]);

        $this->assertInstanceOf(Receipt::class, $tenant->receipts->first());
        $this->assertEquals($tenant->id, $tenant->receipts->first()->tenant_id);
    }

    public function test_tenant_has_active_subscription_relationship()
    {
        $tenant = Tenant::factory()->create();
        $subscription = Subscription::factory()->create([
            'tenant_id' => $tenant->id,
            'status' => 'active'
        ]);

        $this->assertInstanceOf(Subscription::class, $tenant->activeSubscription);
        $this->assertEquals('active', $tenant->activeSubscription->status);
    }

    public function test_tenant_can_be_created()
    {
        $data = [
            'company_name' => 'Test Company',
            'subdomain' => 'test-company',
            'email' => 'test@company.com',
            'status' => 'pending',
            'max_rooms' => 50,
            'max_users' => 5,
        ];

        $tenant = Tenant::create($data);

        $this->assertDatabaseHas('tenants', $data);
        $this->assertEquals('Test Company', $tenant->company_name);
    }

    public function test_tenant_settings_are_cast_to_array()
    {
        $settings = ['timezone' => 'UTC', 'currency' => 'USD'];
        $tenant = Tenant::factory()->create(['settings' => $settings]);

        $this->assertIsArray($tenant->settings);
        $this->assertEquals($settings, $tenant->settings);
    }
}
