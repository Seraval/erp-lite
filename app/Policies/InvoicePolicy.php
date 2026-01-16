<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Invoice;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_invoices');
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->isAdmin() || $user->hasPermission('view_invoices');
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->hasPermission('create_invoices');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        // Can only update unpaid or partially paid invoices
        if ($invoice->status->value === 'paid') {
            return false;
        }
        
        return $user->isAdmin() || $user->hasPermission('edit_invoices');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        // Cannot delete invoices with payments
        if ($invoice->hasPayments()) {
            return false;
        }
        
        return $user->isAdmin() || $user->hasPermission('delete_invoices');
    }
}
