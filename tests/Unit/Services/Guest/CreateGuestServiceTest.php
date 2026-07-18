<?php

namespace Tests\Unit\Services\Guest;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Guest;
use App\Services\Guest\CreateGuestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;

class CreateGuestServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private CreateGuestService $service;
    private Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CreateGuestService::class);
        $this->tenant = Tenant::factory()->create();
    }

    public function test_can_create_guest()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'address' => '123 Main St',
            'city' => 'New York',
            'country' => 'USA',
            'passport_number' => 'AB123456',
            'date_of_birth' => '1990-01-15',
            'preferences' => 'Non-smoking room, extra pillows',
        ];

        $guest = $this->service->execute($data);

        $this->assertDatabaseHas('guests', [
            'id' => $guest->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'tenant_id' => $this->tenant->id,
        ]);
        $this->assertEquals('John', $guest->first_name);
        $this->assertEquals('Doe', $guest->last_name);
    }

    public function test_total_stays_defaults_to_zero()
    {
        $data = [
            'tenant_id' => $this->tenant->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane@example.com',
            'phone' => '+1234567890',
        ];

        $guest = $this->service->execute($data);

        $this->assertEquals(0, $guest->total_stays);
    }

    public function test_throws_exception_when_email_already_exists()
    {
        // Create a guest with an email
        $existingGuest = Guest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'existing@example.com',
        ]);

        // Try to create another guest with the same email
        $data = [
            'tenant_id' => $this->tenant->id,
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'existing@example.com',
            'phone' => '+1234567890',
        ];

        // Expect a QueryException or a generic Exception
        $this->expectException(\Exception::class);
        $this->service->execute($data);
    }
}