<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\SubscriptionStatus;

class SubscriptionStatusTest extends TestCase
{
    public function test_subscription_status_has_correct_values()
    {
        $this->assertEquals('active', SubscriptionStatus::ACTIVE->value);
        $this->assertEquals('expired', SubscriptionStatus::EXPIRED->value);
        $this->assertEquals('cancelled', SubscriptionStatus::CANCELLED->value);
        $this->assertEquals('pending', SubscriptionStatus::PENDING->value);
    }

    public function test_subscription_status_labels_are_correct()
    {
        $this->assertEquals('Active', SubscriptionStatus::ACTIVE->label());
        $this->assertEquals('Expired', SubscriptionStatus::EXPIRED->label());
        $this->assertEquals('Cancelled', SubscriptionStatus::CANCELLED->label());
        $this->assertEquals('Pending', SubscriptionStatus::PENDING->label());
    }

    public function test_subscription_status_colors_are_correct()
    {
        $this->assertEquals('green', SubscriptionStatus::ACTIVE->color());
        $this->assertEquals('red', SubscriptionStatus::EXPIRED->color());
        $this->assertEquals('gray', SubscriptionStatus::CANCELLED->color());
        $this->assertEquals('yellow', SubscriptionStatus::PENDING->color());
    }

    public function test_subscription_status_from_string()
    {
        $this->assertEquals(SubscriptionStatus::ACTIVE, SubscriptionStatus::from('active'));
        $this->assertEquals(SubscriptionStatus::EXPIRED, SubscriptionStatus::from('expired'));
        $this->assertEquals(SubscriptionStatus::CANCELLED, SubscriptionStatus::from('cancelled'));
        $this->assertEquals(SubscriptionStatus::PENDING, SubscriptionStatus::from('pending'));
    }

    public function test_subscription_status_try_from_invalid_string()
    {
        $this->assertNull(SubscriptionStatus::tryFrom('invalid_status'));
    }
}