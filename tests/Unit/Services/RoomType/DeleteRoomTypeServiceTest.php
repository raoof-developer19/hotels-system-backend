<?php

namespace Tests\Unit\Services\RoomType;

use Tests\TestCase;
use Tests\Helpers\TestHelper;
use App\Models\Tenant;
use App\Models\RoomType;
use App\Services\RoomType\DeleteRoomTypeService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteRoomTypeServiceTest extends TestCase
{
    use RefreshDatabase, TestHelper;

    private DeleteRoomTypeService $service;
    private Tenant $tenant;
    private RoomType $roomType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DeleteRoomTypeService::class);
        $this->tenant = Tenant::factory()->create();
        $this->roomType = RoomType::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_delete_room_type()
    {
        $result = $this->service->execute($this->roomType);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('room_types', [
            'id' => $this->roomType->id,
        ]);
    }
}