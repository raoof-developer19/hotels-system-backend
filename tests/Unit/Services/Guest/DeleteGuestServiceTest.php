<?php

namespace Tests\Unit\Services\Guest;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Guest;
use App\Services\Guest\DeleteGuestService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteGuestServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteGuestService $service;
    private Tenant $tenant;
    private Guest $guest;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteGuestService::class);
        $this->tenant = Tenant::factory()->create();
        $this->guest = Guest::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_delete_guest()
    {
        $result = $this->service->execute($this->guest);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('guests', [
            'id' => $this->guest->id,
        ]);
    }
}