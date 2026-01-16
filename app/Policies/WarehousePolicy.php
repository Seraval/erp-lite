<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;

class WarehousePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_warehouses');
    }

    public function view(User $user, Warehouse $warehouse): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_warehouses');
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('manage_warehouses');
    }

    public function update(User $user, Warehouse $warehouse): bool
    {
        return $user->isAdmin() || $user->hasPermission('manage_warehouses');
    }

    public function delete(User $user, Warehouse $warehouse): bool
    {
        return $user->isAdmin() || $user->hasPermission('manage_warehouses');
    }
}
