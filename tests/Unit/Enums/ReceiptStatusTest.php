<?php

namespace Tests\Unit\Enums;

use Tests\TestCase;
use App\Enums\ReceiptStatus;

class ReceiptStatusTest extends TestCase
{
    public function test_receipt_status_has_correct_values()
    {
        $this->assertEquals('pending', ReceiptStatus::PENDING->value);
        $this->assertEquals('verified', ReceiptStatus::VERIFIED->value);
        $this->assertEquals('rejected', ReceiptStatus::REJECTED->value);
    }

    public function test_receipt_status_labels_are_correct()
    {
        $this->assertEquals('Pending Verification', ReceiptStatus::PENDING->label());
        $this->assertEquals('Verified', ReceiptStatus::VERIFIED->label());
        $this->assertEquals('Rejected', ReceiptStatus::REJECTED->label());
    }

    public function test_receipt_status_colors_are_correct()
    {
        $this->assertEquals('yellow', ReceiptStatus::PENDING->color());
        $this->assertEquals('green', ReceiptStatus::VERIFIED->color());
        $this->assertEquals('red', ReceiptStatus::REJECTED->color());
    }

    public function test_receipt_status_from_string()
    {
        $this->assertEquals(ReceiptStatus::PENDING, ReceiptStatus::from('pending'));
        $this->assertEquals(ReceiptStatus::VERIFIED, ReceiptStatus::from('verified'));
        $this->assertEquals(ReceiptStatus::REJECTED, ReceiptStatus::from('rejected'));
    }

    public function test_receipt_status_try_from_invalid_string()
    {
        $this->assertNull(ReceiptStatus::tryFrom('invalid_status'));
    }
}