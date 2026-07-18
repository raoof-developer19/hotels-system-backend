<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Booking;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->tenant_id === $booking->tenant_id || $user->role === 'super_admin';
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $user->tenant_id === $booking->tenant_id || $user->role === 'super_admin';
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->role === 'super_admin';
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->tenant_id === $booking->tenant_id || $user->role === 'super_admin';
    }

    public function checkIn(User $user, Booking $booking): bool
    {
        return $user->tenant_id === $booking->tenant_id || $user->role === 'super_admin';
    }

    public function checkOut(User $user, Booking $booking): bool
    {
        return $user->tenant_id === $booking->tenant_id || $user->role === 'super_admin';
    }
}