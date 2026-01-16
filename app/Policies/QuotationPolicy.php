<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Quotation;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_quotations');
    }

    public function view(User $user, Quotation $quotation): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_quotations');
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('create_quotations');
    }

    public function update(User $user, Quotation $quotation): bool
    {
        // Cannot update approved quotations
        if ($quotation->status->value === 'approved') {
            return false;
        }
        
        return $user->isAdmin() || $user->hasPermission('edit_quotations');
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return $user->isAdmin() || $user->hasPermission('delete_quotations');
    }
}
