<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GuestControllerTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private Tenant $tenant;
    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tenant = Tenant::factory()->create();
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_user_can_list_guests()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Guest::factory(3)->create(['tenant_id' => $this->tenant->id]);

        $response = $this->getJson('/api/guests', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_can_create_guest()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->postJson('/api/guests', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'address' => '123 Main St',
            'city' => 'New York',
            'country' => 'USA',
            'passport_number' => 'AB123456',
            'date_of_birth' => '1990-01-15',
            'preferences' => 'Non-smoking room',
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'first_name',
                    'last_name',
                    'email',
                    'full_name'
                ]
            ]);

        $this->assertDatabaseHas('guests', [
            'email' => 'john@example.com',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_user_can_view_guest()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/guests/' . $this->guest->id, $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'id',
                    'first_name',
                    'last_name',
                    'email',
                    'full_name'
                ]
            ]);
    }

    public function test_user_can_update_guest()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->putJson('/api/guests/' . $this->guest->id, [
            'first_name' => 'Jonathan',
            'phone' => '+9876543210',
            'preferences' => 'Sea view room',
        ], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Guest updated successfully'
            ]);

        $this->assertDatabaseHas('guests', [
            'id' => $this->guest->id,
            'first_name' => 'Jonathan',
            'phone' => '+9876543210',
        ]);
    }

    public function test_user_can_delete_guest()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->deleteJson('/api/guests/' . $this->guest->id, [], $headers);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Guest deleted successfully'
            ]);

        $this->assertDatabaseMissing('guests', [
            'id' => $this->guest->id,
        ]);
    }

    public function test_user_can_search_guests()
    {
        $user = $this->createUser(['tenant_id' => $this->tenant->id]);
        $headers = $this->getAuthHeaders($user);

        Guest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@example.com',
        ]);

        $response = $this->getJson('/api/guests/search/jane', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data'
            ]);
    }

    public function test_user_cannot_view_guest_from_different_tenant()
    {
        $otherTenant = Tenant::factory()->create();
        $user = $this->createUser(['tenant_id' => $otherTenant->id]);
        $headers = $this->getAuthHeaders($user);

        $response = $this->getJson('/api/guests/' . $this->guest->id, $headers);

        $response->assertStatus(403);
    }
}