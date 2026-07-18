<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\PaymentStatus;

class PaymentStatusTest extends TestCase
{
    public function test_payment_status_has_correct_values()
    {
        $this->assertEquals('pending', PaymentStatus::PENDING->value);
        $this->assertEquals('completed', PaymentStatus::COMPLETED->value);
        $this->assertEquals('failed', PaymentStatus::FAILED->value);
        $this->assertEquals('refunded', PaymentStatus::REFUNDED->value);
    }

    public function test_payment_status_labels_are_correct()
    {
        $this->assertEquals('Pending', PaymentStatus::PENDING->label());
        $this->assertEquals('Completed', PaymentStatus::COMPLETED->label());
        $this->assertEquals('Failed', PaymentStatus::FAILED->label());
        $this->assertEquals('Refunded', PaymentStatus::REFUNDED->label());
    }

    public function test_payment_status_colors_are_correct()
    {
        $this->assertEquals('yellow', PaymentStatus::PENDING->color());
        $this->assertEquals('green', PaymentStatus::COMPLETED->color());
        $this->assertEquals('red', PaymentStatus::FAILED->color());
        $this->assertEquals('gray', PaymentStatus::REFUNDED->color());
    }

    public function test_payment_status_is_successful()
    {
        $this->assertFalse(PaymentStatus::PENDING->isSuccessful());
        $this->assertTrue(PaymentStatus::COMPLETED->isSuccessful());
        $this->assertFalse(PaymentStatus::FAILED->isSuccessful());
        $this->assertFalse(PaymentStatus::REFUNDED->isSuccessful());
    }

    public function test_payment_status_is_failed()
    {
        $this->assertFalse(PaymentStatus::PENDING->isFailed());
        $this->assertFalse(PaymentStatus::COMPLETED->isFailed());
        $this->assertTrue(PaymentStatus::FAILED->isFailed());
        $this->assertTrue(PaymentStatus::REFUNDED->isFailed());
    }

    public function test_payment_status_from_string()
    {
        $this->assertEquals(PaymentStatus::PENDING, PaymentStatus::from('pending'));
        $this->assertEquals(PaymentStatus::COMPLETED, PaymentStatus::from('completed'));
        $this->assertEquals(PaymentStatus::FAILED, PaymentStatus::from('failed'));
        $this->assertEquals(PaymentStatus::REFUNDED, PaymentStatus::from('refunded'));
    }

    public function test_payment_status_try_from_invalid_string()
    {
        $this->assertNull(PaymentStatus::tryFrom('invalid_status'));
    }
}