<?php

namespace Tests\Unit\Services\Guest;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Guest;
use App\Services\Guest\UpdateGuestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;

class UpdateGuestServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private UpdateGuestService $service;
    private Tenant $tenant;
    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(UpdateGuestService::class);
        $this->tenant = Tenant::factory()->create();
        $this->guest = Guest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
        ]);
    }

    public function test_can_update_guest()
    {
        $data = [
            'first_name' => 'Jonathan',
            'last_name' => 'Smith',
            'phone' => '+9876543210',
            'preferences' => 'Sea view room',
        ];

        $guest = $this->service->execute($this->guest, $data);

        $this->assertEquals('Jonathan', $guest->first_name);
        $this->assertEquals('Smith', $guest->last_name);
        $this->assertEquals('+9876543210', $guest->phone);
        $this->assertEquals('Sea view room', $guest->preferences);
        $this->assertDatabaseHas('guests', [
            'id' => $this->guest->id,
            'first_name' => 'Jonathan',
        ]);
    }

    public function test_updates_only_provided_fields()
    {
        $originalFirstName = $this->guest->first_name;
        $originalEmail = $this->guest->email;

        $data = ['phone' => '+9876543210'];

        $guest = $this->service->execute($this->guest, $data);

        $this->assertEquals($originalFirstName, $guest->first_name);
        $this->assertEquals($originalEmail, $guest->email);
        $this->assertEquals('+9876543210', $guest->phone);
    }

    public function test_throws_exception_when_email_already_exists()
    {
        // Create another guest with a different email
        $otherGuest = Guest::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'other@example.com',
        ]);

        // Try to update the first guest with the email of the second guest
        $data = ['email' => 'other@example.com'];

        $this->expectException(\Exception::class);
        $this->service->execute($this->guest, $data);
    }
}