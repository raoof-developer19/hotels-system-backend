<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\BillingCycle;

class BillingCycleTest extends TestCase
{
    public function test_billing_cycle_has_correct_values()
    {
        $this->assertEquals('monthly', BillingCycle::MONTHLY->value);
        $this->assertEquals('quarterly', BillingCycle::QUARTERLY->value);
        $this->assertEquals('yearly', BillingCycle::YEARLY->value);
    }

    public function test_billing_cycle_labels_are_correct()
    {
        $this->assertEquals('Monthly', BillingCycle::MONTHLY->label());
        $this->assertEquals('Quarterly', BillingCycle::QUARTERLY->label());
        $this->assertEquals('Yearly', BillingCycle::YEARLY->label());
    }

    public function test_billing_cycle_months_are_correct()
    {
        $this->assertEquals(1, BillingCycle::MONTHLY->months());
        $this->assertEquals(3, BillingCycle::QUARTERLY->months());
        $this->assertEquals(12, BillingCycle::YEARLY->months());
    }

    public function test_billing_cycle_from_string()
    {
        $this->assertEquals(BillingCycle::MONTHLY, BillingCycle::from('monthly'));
        $this->assertEquals(BillingCycle::QUARTERLY, BillingCycle::from('quarterly'));
        $this->assertEquals(BillingCycle::YEARLY, BillingCycle::from('yearly'));
    }

    public function test_billing_cycle_try_from_invalid_string()
    {
        $this->assertNull(BillingCycle::tryFrom('invalid_cycle'));
    }
}