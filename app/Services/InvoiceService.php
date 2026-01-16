<?php

namespace App\Services;

use App\Exceptions\CannotDeleteInvoiceException;
use App\Exceptions\CreditLimitExceededException;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(
        private InvoiceRepository $invoiceRepo,
        private InventoryService $inventoryService,
        private AuditService $auditService
    ) {}

    public function createInvoice(array $data): Invoice
    {
        DB::beginTransaction();
        try {
            // Validate stock availability
            $this->inventoryService->validateStock($data['items'], $data['warehouse_id']);

            // Check credit limit if enabled
            if (isset($data['check_credit_limit']) && $data['check_credit_limit']) {
                $this->validateCreditLimit($data['customer_id'], $data['total']);
            }

            // Generate invoice number if not provided
            if (!isset($data['invoice_number'])) {
                $data['invoice_number'] = $this->invoiceRepo->generateInvoiceNumber();
            }

            // Calculate totals
            $data['balance'] = $data['total'];
            $data['paid_amount'] = 0;

            // Create invoice
            $invoice = $this->invoiceRepo->create($data);

            // Create invoice items
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }

            // Deduct inventory
            $this->inventoryService->deductStock($invoice);

            // Log audit trail
            $this->auditService->log($invoice, 'created', null, $invoice->toArray());

            DB::commit();
            
            return $invoice->load(['items.product', 'customer', 'warehouse']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        // Prevent update if invoice has payments
        if ($invoice->hasPayments()) {
            throw new CannotDeleteInvoiceException('Cannot update invoice that has payments.');
        }

        DB::beginTransaction();
        try {
            $oldValues = $invoice->toArray();

            // Restore old inventory
            $this->inventoryService->restoreStock($invoice);

            // Validate new stock
            $this->inventoryService->validateStock($data['items'], $data['warehouse_id']);

            // Update invoice
            $this->invoiceRepo->update($invoice, $data);

            // Update items
            $invoice->items()->delete();
            foreach ($data['items'] as $itemData) {
                $invoice->items()->create($itemData);
            }

            // Deduct new inventory
            $invoice->refresh();
            $this->inventoryService->deductStock($invoice);

            // Log audit trail
            $this->auditService->log($invoice, 'updated', $oldValues, $invoice->toArray());

            DB::commit();
            
            return $invoice->load(['items.product', 'customer', 'warehouse']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteInvoice(Invoice $invoice): void
    {
        // Prevent deletion if invoice has payments
        if ($invoice->hasPayments()) {
            throw new CannotDeleteInvoiceException();
        }

        DB::beginTransaction();
        try {
            $oldValues = $invoice->toArray();

            // Restore inventory
            $this->inventoryService->restoreStock($invoice);

            // Delete invoice (cascade will delete items)
            $this->invoiceRepo->delete($invoice);

            // Log audit trail
            $this->auditService->log($invoice, 'deleted', $oldValues, null);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function validateCreditLimit(int $customerId, float $invoiceTotal): void
    {
        $customer = \App\Models\Customer::find($customerId);
        
        if ($customer && $customer->credit_limit > 0) {
            $newBalance = $customer->outstanding_balance + $invoiceTotal;
            
            if ($newBalance > $customer->credit_limit) {
                throw new CreditLimitExceededException(
                    $customer->name,
                    $customer->credit_limit,
                    $newBalance
                );
            }
        }
    }
}
