<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payment;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_payments');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_payments');
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('create_payments');
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || $user->hasPermission('edit_payments');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || $user->hasPermission('delete_payments');
    }
}
