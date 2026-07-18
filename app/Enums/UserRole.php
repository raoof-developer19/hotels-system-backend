<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case RECEPTIONIST = 'receptionist';
    case GUEST = 'guest';

    public function label(): string
    {
        return match($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin',
            self::MANAGER => 'Manager',
            self::RECEPTIONIST => 'Receptionist',
            self::GUEST => 'Guest',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::SUPER_ADMIN => ['*'],
            self::ADMIN => [
                'view_dashboard',
                'manage_hotels',
                'manage_rooms',
                'manage_bookings',
                'manage_guests',
                'manage_users',
                'manage_reports'
            ],
            self::MANAGER => [
                'view_dashboard',
                'manage_rooms',
                'manage_bookings',
                'manage_guests',
                'view_reports'
            ],
            self::RECEPTIONIST => [
                'view_dashboard',
                'create_bookings',
                'edit_bookings',
                'check_in_out',
                'manage_guests'
            ],
            self::GUEST => [
                'view_profile',
                'edit_profile',
                'view_bookings'
            ],
        };
    }

    public function isAdmin(): bool
    {
        return in_array($this, [self::SUPER_ADMIN, self::ADMIN]);
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::ADMIN, self::MANAGER, self::RECEPTIONIST]);
    }
}