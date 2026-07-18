<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\BaseService;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionMethod;

class BaseServiceTest extends TestCase
{
    use RefreshDatabase;

    private BaseService $service;
    private ReflectionMethod $generateUniqueReference;
    private ReflectionMethod $calculateNights;
    private ReflectionMethod $calculateTotalPrice;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new class extends BaseService {};

        $this->generateUniqueReference = new ReflectionMethod($this->service, 'generateUniqueReference');
        $this->generateUniqueReference->setAccessible(true);

        $this->calculateNights = new ReflectionMethod($this->service, 'calculateNights');
        $this->calculateNights->setAccessible(true);

        $this->calculateTotalPrice = new ReflectionMethod($this->service, 'calculateTotalPrice');
        $this->calculateTotalPrice->setAccessible(true);
    }

    public function test_generate_unique_reference()
    {
        $reference = $this->generateUniqueReference->invoke($this->service, 'BK', Booking::class, 'booking_reference');

        $this->assertStringStartsWith('BK-', $reference);
        $this->assertEquals(11, strlen($reference));
    }

    public function test_generate_unique_reference_creates_unique_values()
    {
        $references = [];
        for ($i = 0; $i < 10; $i++) {
            $references[] = $this->generateUniqueReference->invoke($this->service, 'BK', Booking::class, 'booking_reference');
        }

        $this->assertCount(10, array_unique($references));
    }

    public function test_calculate_nights()
    {
        $checkIn = now()->addDays(5);
        $checkOut = now()->addDays(10);

        $nights = $this->calculateNights->invoke($this->service, $checkIn, $checkOut);

        $this->assertEquals(5, $nights);
    }

    public function test_calculate_nights_returns_zero_for_same_day()
    {
        $checkIn = now();
        $checkOut = now();

        $nights = $this->calculateNights->invoke($this->service, $checkIn, $checkOut);

        $this->assertEquals(0, $nights);
    }

    public function test_calculate_total_price()
    {
        $price = $this->calculateTotalPrice->invoke($this->service, 100, 5, 2);

        $this->assertEquals(1000, $price);
    }

    public function test_calculate_total_price_with_default_quantity()
    {
        $price = $this->calculateTotalPrice->invoke($this->service, 100, 5);

        $this->assertEquals(500, $price);
    }
}