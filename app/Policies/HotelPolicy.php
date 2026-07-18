<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Hotel;

class HotelPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Hotel $hotel): bool
    {
        return $user->tenant_id === $hotel->tenant_id || $user->role === 'super_admin';
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Hotel $hotel): bool
    {
        return $user->tenant_id === $hotel->tenant_id || $user->role === 'super_admin';
    }

    public function delete(User $user, Hotel $hotel): bool
    {
        return $user->role === 'super_admin';
    }
}