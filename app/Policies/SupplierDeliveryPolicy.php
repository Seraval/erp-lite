<?php

namespace App\Policies;

use App\Models\SupplierDelivery;
use App\Models\User;

class SupplierDeliveryPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SupplierDelivery $delivery): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, SupplierDelivery $delivery): bool
    {
        return $delivery->status === 'pending';
    }

    public function delete(User $user, SupplierDelivery $delivery): bool
    {
        return $delivery->status !== 'confirmed';
    }

    public function confirm(User $user, SupplierDelivery $delivery): bool
    {
        return $delivery->status === 'pending';
    }

    public function cancel(User $user, SupplierDelivery $delivery): bool
    {
        return $delivery->status === 'pending';
    }
}
