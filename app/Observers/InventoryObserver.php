<?php

namespace App\Observers;

use App\Models\Inventory;
use App\Services\AuditService;

class InventoryObserver
{
    public function __construct(private AuditService $auditService)
    {
    }

    public function created(Inventory $inventory): void
    {
        $this->auditService->log($inventory, 'created', [
            'product_id' => $inventory->product_id,
            'warehouse_id' => $inventory->warehouse_id,
            'quantity' => $inventory->quantity,
        ]);
    }

    public function updated(Inventory $inventory): void
    {
        $changes = $inventory->getChanges();
        
        // Only log if quantity or reserved quantity changed
        if (isset($changes['quantity']) || isset($changes['reserved_quantity'])) {
            $this->auditService->log($inventory, 'updated', [
                'product_id' => $inventory->product_id,
                'warehouse_id' => $inventory->warehouse_id,
                'changes' => $changes,
                'original' => $inventory->getOriginal(),
            ]);
        }
    }

    public function deleted(Inventory $inventory): void
    {
        $this->auditService->log($inventory, 'deleted', [
            'product_id' => $inventory->product_id,
            'warehouse_id' => $inventory->warehouse_id,
            'quantity' => $inventory->quantity,
        ]);
    }
}
