<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Invoice;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Invoice $invoice): bool
    {
        // Can only update unpaid or partially paid invoices
        if ($invoice->status->value === 'paid') {
            return false;
        }
        
        return true;
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        // Cannot delete invoices with payments
        if ($invoice->hasPayments()) {
            return false;
        }
        
        return true;
    }
}
