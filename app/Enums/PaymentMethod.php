<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case CREDIT_CARD = 'credit_card';
    case DEBIT_CARD = 'debit_card';
    case BANK_TRANSFER = 'bank_transfer';
    case MOBILE_PAYMENT = 'mobile_payment';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'Cash',
            self::CREDIT_CARD => 'Credit Card',
            self::DEBIT_CARD => 'Debit Card',
            self::BANK_TRANSFER => 'Bank Transfer',
            self::MOBILE_PAYMENT => 'Mobile Payment',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::CASH => 'fa-money-bill',
            self::CREDIT_CARD => 'fa-credit-card',
            self::DEBIT_CARD => 'fa-credit-card',
            self::BANK_TRANSFER => 'fa-university',
            self::MOBILE_PAYMENT => 'fa-mobile-alt',
        };
    }
}