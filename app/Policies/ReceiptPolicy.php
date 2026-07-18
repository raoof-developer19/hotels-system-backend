<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Receipt;

class ReceiptPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Receipt $receipt): bool
    {
        return $user->tenant_id === $receipt->tenant_id || $user->role === 'super_admin';
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Receipt $receipt): bool
    {
        return $user->tenant_id === $receipt->tenant_id || $user->role === 'super_admin';
    }

    public function delete(User $user, Receipt $receipt): bool
    {
        return $user->role === 'super_admin';
    }

    public function verify(User $user, Receipt $receipt): bool
    {
        return $user->role === 'super_admin';
    }
}