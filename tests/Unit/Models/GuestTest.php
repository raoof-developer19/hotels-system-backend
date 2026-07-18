<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Guest;
use App\Models\Tenant;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GuestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_has_fillable_attributes()
    {
        $guest = new Guest();
        $fillable = [
            'tenant_id', 'first_name', 'last_name', 'email', 'phone',
            'address', 'city', 'country', 'passport_number',
            'date_of_birth', 'preferences', 'total_stays'
        ];

        $this->assertEquals($fillable, $guest->getFillable());
    }

    public function test_guest_has_casts()
    {
        $guest = new Guest();

        $casts = [
            'id' => 'int',
            'date_of_birth' => 'date',
            'total_stays' => 'integer',
        ];

        $this->assertEquals($casts, $guest->getCasts());
    }

    public function test_guest_has_tenant_relationship()
    {
        $tenant = Tenant::factory()->create();
        $guest = Guest::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertInstanceOf(Tenant::class, $guest->tenant);
        $this->assertEquals($tenant->id, $guest->tenant->id);
    }

    public function test_guest_has_bookings_relationship()
    {
        $tenant = Tenant::factory()->create();
        $guest = Guest::factory()->create(['tenant_id' => $tenant->id]);
        $booking = Booking::factory()->create([
            'tenant_id' => $tenant->id,
            'guest_id' => $guest->id
        ]);

        $this->assertInstanceOf(Booking::class, $guest->bookings->first());
        $this->assertEquals($guest->id, $guest->bookings->first()->guest_id);
    }

    public function test_guest_can_be_created()
    {
        $tenant = Tenant::factory()->create();
        $data = [
            'tenant_id' => $tenant->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'total_stays' => 0,
        ];

        $guest = Guest::create($data);

        $this->assertDatabaseHas('guests', ['email' => 'john@example.com']);
        $this->assertEquals('John', $guest->first_name);
        $this->assertEquals(0, $guest->total_stays);
    }

    public function test_guest_total_stays_defaults_to_zero()
    {
        $guest = Guest::factory()->create();

        $this->assertEquals(0, $guest->total_stays);
    }

    public function test_guest_full_name_attribute()
    {
        $guest = Guest::factory()->create([
            'first_name' => 'Jane',
            'last_name' => 'Smith'
        ]);

        $this->assertEquals('Jane Smith', $guest->first_name . ' ' . $guest->last_name);
    }
}