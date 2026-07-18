<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\PaymentMethod;

class PaymentMethodTest extends TestCase
{
    public function test_payment_method_has_correct_values()
    {
        $this->assertEquals('cash', PaymentMethod::CASH->value);
        $this->assertEquals('credit_card', PaymentMethod::CREDIT_CARD->value);
        $this->assertEquals('debit_card', PaymentMethod::DEBIT_CARD->value);
        $this->assertEquals('bank_transfer', PaymentMethod::BANK_TRANSFER->value);
        $this->assertEquals('mobile_payment', PaymentMethod::MOBILE_PAYMENT->value);
    }

    public function test_payment_method_labels_are_correct()
    {
        $this->assertEquals('Cash', PaymentMethod::CASH->label());
        $this->assertEquals('Credit Card', PaymentMethod::CREDIT_CARD->label());
        $this->assertEquals('Debit Card', PaymentMethod::DEBIT_CARD->label());
        $this->assertEquals('Bank Transfer', PaymentMethod::BANK_TRANSFER->label());
        $this->assertEquals('Mobile Payment', PaymentMethod::MOBILE_PAYMENT->label());
    }

    public function test_payment_method_icons_are_correct()
    {
        $this->assertEquals('fa-money-bill', PaymentMethod::CASH->icon());
        $this->assertEquals('fa-credit-card', PaymentMethod::CREDIT_CARD->icon());
        $this->assertEquals('fa-credit-card', PaymentMethod::DEBIT_CARD->icon());
        $this->assertEquals('fa-university', PaymentMethod::BANK_TRANSFER->icon());
        $this->assertEquals('fa-mobile-alt', PaymentMethod::MOBILE_PAYMENT->icon());
    }

    public function test_payment_method_from_string()
    {
        $this->assertEquals(PaymentMethod::CASH, PaymentMethod::from('cash'));
        $this->assertEquals(PaymentMethod::CREDIT_CARD, PaymentMethod::from('credit_card'));
        $this->assertEquals(PaymentMethod::DEBIT_CARD, PaymentMethod::from('debit_card'));
        $this->assertEquals(PaymentMethod::BANK_TRANSFER, PaymentMethod::from('bank_transfer'));
        $this->assertEquals(PaymentMethod::MOBILE_PAYMENT, PaymentMethod::from('mobile_payment'));
    }

    public function test_payment_method_try_from_invalid_string()
    {
        $this->assertNull(PaymentMethod::tryFrom('invalid_method'));
    }
}