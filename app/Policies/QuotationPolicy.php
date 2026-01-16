<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Quotation;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Quotation $quotation): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Quotation $quotation): bool
    {
        // Cannot update approved quotations
        if ($quotation->status->value === 'approved') {
            return false;
        }
        
        return true;
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return true;
    }
}
