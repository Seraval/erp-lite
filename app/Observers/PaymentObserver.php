<?php

namespace App\Observers;

use App\Models\Payment;
use App\Services\AuditService;

class PaymentObserver
{
    public function __construct(private AuditService $auditService)
    {
    }

    public function created(Payment $payment): void
    {
        $this->auditService->log($payment, 'created', [
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
            'payment_method' => $payment->payment_method->value,
            'reference_number' => $payment->reference_number,
        ]);
    }

    public function updated(Payment $payment): void
    {
        $changes = $payment->getChanges();
        
        if (count($changes) > 0) {
            $this->auditService->log($payment, 'updated', [
                'changes' => $changes,
                'original' => $payment->getOriginal(),
            ]);
        }
    }

    public function deleted(Payment $payment): void
    {
        $this->auditService->log($payment, 'deleted', [
            'invoice_id' => $payment->invoice_id,
            'amount' => $payment->amount,
        ]);
    }
}
