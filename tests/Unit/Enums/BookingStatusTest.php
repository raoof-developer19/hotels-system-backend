<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\BookingStatus;

class BookingStatusTest extends TestCase
{
    public function test_booking_status_has_correct_values()
    {
        $this->assertEquals('pending', BookingStatus::PENDING->value);
        $this->assertEquals('confirmed', BookingStatus::CONFIRMED->value);
        $this->assertEquals('checked_in', BookingStatus::CHECKED_IN->value);
        $this->assertEquals('checked_out', BookingStatus::CHECKED_OUT->value);
        $this->assertEquals('cancelled', BookingStatus::CANCELLED->value);
    }

    public function test_booking_status_labels_are_correct()
    {
        $this->assertEquals('Pending', BookingStatus::PENDING->label());
        $this->assertEquals('Confirmed', BookingStatus::CONFIRMED->label());
        $this->assertEquals('Checked In', BookingStatus::CHECKED_IN->label());
        $this->assertEquals('Checked Out', BookingStatus::CHECKED_OUT->label());
        $this->assertEquals('Cancelled', BookingStatus::CANCELLED->label());
    }

    public function test_booking_status_colors_are_correct()
    {
        $this->assertEquals('yellow', BookingStatus::PENDING->color());
        $this->assertEquals('blue', BookingStatus::CONFIRMED->color());
        $this->assertEquals('green', BookingStatus::CHECKED_IN->color());
        $this->assertEquals('gray', BookingStatus::CHECKED_OUT->color());
        $this->assertEquals('red', BookingStatus::CANCELLED->color());
    }

    public function test_booking_status_is_active()
    {
        $this->assertFalse(BookingStatus::PENDING->isActive());
        $this->assertTrue(BookingStatus::CONFIRMED->isActive());
        $this->assertTrue(BookingStatus::CHECKED_IN->isActive());
        $this->assertFalse(BookingStatus::CHECKED_OUT->isActive());
        $this->assertFalse(BookingStatus::CANCELLED->isActive());
    }

    public function test_booking_status_can_check_in()
    {
        $this->assertTrue(BookingStatus::PENDING->canCheckIn());
        $this->assertTrue(BookingStatus::CONFIRMED->canCheckIn());
        $this->assertFalse(BookingStatus::CHECKED_IN->canCheckIn());
        $this->assertFalse(BookingStatus::CHECKED_OUT->canCheckIn());
        $this->assertFalse(BookingStatus::CANCELLED->canCheckIn());
    }

    public function test_booking_status_can_check_out()
    {
        $this->assertFalse(BookingStatus::PENDING->canCheckOut());
        $this->assertFalse(BookingStatus::CONFIRMED->canCheckOut());
        $this->assertTrue(BookingStatus::CHECKED_IN->canCheckOut());
        $this->assertFalse(BookingStatus::CHECKED_OUT->canCheckOut());
        $this->assertFalse(BookingStatus::CANCELLED->canCheckOut());
    }

    public function test_booking_status_can_cancel()
    {
        $this->assertTrue(BookingStatus::PENDING->canCancel());
        $this->assertTrue(BookingStatus::CONFIRMED->canCancel());
        $this->assertFalse(BookingStatus::CHECKED_IN->canCancel());
        $this->assertFalse(BookingStatus::CHECKED_OUT->canCancel());
        $this->assertFalse(BookingStatus::CANCELLED->canCancel());
    }

    public function test_booking_status_from_string()
    {
        $this->assertEquals(BookingStatus::PENDING, BookingStatus::from('pending'));
        $this->assertEquals(BookingStatus::CONFIRMED, BookingStatus::from('confirmed'));
        $this->assertEquals(BookingStatus::CHECKED_IN, BookingStatus::from('checked_in'));
        $this->assertEquals(BookingStatus::CHECKED_OUT, BookingStatus::from('checked_out'));
        $this->assertEquals(BookingStatus::CANCELLED, BookingStatus::from('cancelled'));
    }

    public function test_booking_status_try_from_invalid_string()
    {
        $this->assertNull(BookingStatus::tryFrom('invalid_status'));
    }
}