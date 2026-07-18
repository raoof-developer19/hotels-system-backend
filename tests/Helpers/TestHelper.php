<?php

namespace Tests\Helpers;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

trait TestHelper
{
    use RefreshDatabase, WithFaker;

    protected function createUser(array $attributes = []): User
    {
        $tenant = Tenant::factory()->create();
        return User::factory()->create(array_merge([
            'tenant_id' => $tenant->id,
            'is_active' => true,
        ], $attributes));
    }

    protected function createSuperAdmin(): User
    {
        return $this->createUser(['role' => 'super_admin']);
    }

    protected function createAdmin(): User
    {
        return $this->createUser(['role' => 'admin']);
    }

    protected function createReceptionist(): User
    {
        return $this->createUser(['role' => 'receptionist']);
    }

    protected function actingAsUser(?User $user = null)
    {
        $user = $user ?? $this->createUser();
        return $this->actingAs($user);
    }

    protected function actingAsSuperAdmin()
    {
        $user = $this->createSuperAdmin();
        return $this->actingAs($user);
    }

    protected function actingAsAdmin()
    {
        $user = $this->createAdmin();
        return $this->actingAs($user);
    }

    protected function getAuthHeaders(User $user): array
    {
        $token = $user->createToken('test-token')->plainTextToken;
        return [
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ];
    }

    protected function createTestHotel($tenant): Hotel
    {
        return Hotel::factory()->create(['tenant_id' => $tenant->id]);
    }

    protected function createTestRoomType($tenant): RoomType
    {
        return RoomType::factory()->create(['tenant_id' => $tenant->id]);
    }

    protected function createTestRoom($tenant, $hotel, $roomType): Room
    {
        return Room::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id,
            'room_type_id' => $roomType->id,
            'is_available' => true,
        ]);
    }

    protected function createTestGuest($tenant): Guest
    {
        return Guest::factory()->create(['tenant_id' => $tenant->id]);
    }

    protected function createTestBooking($tenant, $hotel, $guest): Booking
    {
        return Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'hotel_id' => $hotel->id,
            'guest_id' => $guest->id,
        ]);
    }
}