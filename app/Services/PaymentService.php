<?php

namespace App\Services;

use App\Exceptions\InvalidPaymentAmountException;
use App\Exceptions\InvalidPaymentDateException;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use App\Repositories\InvoiceRepository;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private PaymentRepository $paymentRepo,
        private InvoiceRepository $invoiceRepo,
        private AuditService $auditService
    ) {}

    public function createPayment(array $data): Payment
    {
        DB::beginTransaction();
        try {
            // Get invoice
            $invoice = $this->invoiceRepo->findOrFail($data['invoice_id']);

            // Validate payment amount
            if ($data['amount'] > $invoice->balance) {
                throw new InvalidPaymentAmountException($data['amount'], $invoice->balance);
            }

            // Validate payment date
            if (isset($data['payment_date']) && $data['payment_date'] < $invoice->invoice_date->format('Y-m-d')) {
                throw new InvalidPaymentDateException();
            }

            // Set customer_id from invoice
            $data['customer_id'] = $invoice->customer_id;
            $data['created_by'] = auth()->id();

            // Create payment
            $payment = $this->paymentRepo->create($data);

            // Update invoice paid_amount and balance
            $invoice->paid_amount += $data['amount'];
            $invoice->balance -= $data['amount'];
            $invoice->updateStatus();
            $invoice->save();

            // Log audit trail
            $this->auditService->log($payment, 'created', null, $payment->toArray());
            $this->auditService->log($invoice, 'payment_added', [], ['payment_id' => $payment->id]);

            DB::commit();
            
            return $payment->load(['invoice', 'customer', 'creator']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deletePayment(Payment $payment): void
    {
        DB::beginTransaction();
        try {
            $oldValues = $payment->toArray();
            $invoice = $payment->invoice;

            // Reverse invoice amounts
            $invoice->paid_amount -= $payment->amount;
            $invoice->balance += $payment->amount;
            $invoice->updateStatus();
            $invoice->save();

            // Delete payment
            $this->paymentRepo->delete($payment);

            // Log audit trail
            $this->auditService->log($payment, 'deleted', $oldValues, null);
            $this->auditService->log($invoice, 'payment_removed', [], ['payment_id' => $payment->id]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
