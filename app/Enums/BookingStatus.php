<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CHECKED_IN = 'checked_in';
    case CHECKED_OUT = 'checked_out';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::CONFIRMED => 'Confirmed',
            self::CHECKED_IN => 'Checked In',
            self::CHECKED_OUT => 'Checked Out',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'yellow',
            self::CONFIRMED => 'blue',
            self::CHECKED_IN => 'green',
            self::CHECKED_OUT => 'gray',
            self::CANCELLED => 'red',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::CONFIRMED, self::CHECKED_IN]);
    }

    public function canCheckIn(): bool
    {
        return in_array($this, [self::PENDING, self::CONFIRMED]);
    }

    public function canCheckOut(): bool
    {
        return $this === self::CHECKED_IN;
    }

    public function canCancel(): bool
    {
        return in_array($this, [self::PENDING, self::CONFIRMED]);
    }
}