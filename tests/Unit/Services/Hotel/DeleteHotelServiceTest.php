<?php

namespace Tests\Unit\Services\Hotel;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Services\Hotel\DeleteHotelService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteHotelServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteHotelService $service;
    private Tenant $tenant;
    private Hotel $hotel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteHotelService::class);
        $this->tenant = Tenant::factory()->create();
        $this->hotel = Hotel::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_delete_hotel()
    {
        $result = $this->service->execute($this->hotel);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('hotels', [
            'id' => $this->hotel->id,
        ]);
    }
}