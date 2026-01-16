<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Services\AuditService;

class InvoiceObserver
{
    public function __construct(private AuditService $auditService)
    {
    }

    public function created(Invoice $invoice): void
    {
        $this->auditService->log($invoice, 'created', [
            'invoice_number' => $invoice->invoice_number,
            'customer_id' => $invoice->customer_id,
            'total' => $invoice->total,
        ]);
    }

    public function updated(Invoice $invoice): void
    {
        $changes = $invoice->getChanges();
        
        if (count($changes) > 0) {
            $this->auditService->log($invoice, 'updated', [
                'changes' => $changes,
                'original' => $invoice->getOriginal(),
            ]);
        }
    }

    public function deleted(Invoice $invoice): void
    {
        $this->auditService->log($invoice, 'deleted', [
            'invoice_number' => $invoice->invoice_number,
            'total' => $invoice->total,
        ]);
    }
}
