<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Invoice;
use App\Repositories\InventoryRepository;

class InventoryService
{
    public function __construct(
        private InventoryRepository $inventoryRepo
    ) {}

    public function validateStock(array $items, int $warehouseId): void
    {
        foreach ($items as $item) {
            $inventory = $this->inventoryRepo->findByProductAndWarehouse(
                $item['product_id'],
                $warehouseId
            );

            $available = $inventory->quantity_on_hand ?? 0;
            $required = $item['quantity'];

            if ($available < $required) {
                throw new InsufficientStockException(
                    $inventory->product->name ?? 'Unknown',
                    $required,
                    $available
                );
            }
        }
    }

    public function deductStock(Invoice $invoice): void
    {
        foreach ($invoice->items as $item) {
            $this->inventoryRepo->updateStock(
                $item->product_id,
                $invoice->warehouse_id,
                -$item->quantity
            );
        }
    }

    public function restoreStock(Invoice $invoice): void
    {
        foreach ($invoice->items as $item) {
            $this->inventoryRepo->updateStock(
                $item->product_id,
                $invoice->warehouse_id,
                $item->quantity
            );
        }
    }

    public function addStock(int $productId, int $warehouseId, int $quantity): void
    {
        $this->inventoryRepo->updateStock($productId, $warehouseId, $quantity);
    }

    public function increaseStock(int $productId, int $warehouseId, int $quantity, float $unitCost): void
    {
        $inventory = $this->inventoryRepo->findByProductAndWarehouse($productId, $warehouseId);

        if ($inventory) {
            // Update existing inventory with weighted average cost
            $oldQty = $inventory->quantity_on_hand;
            $oldCost = $inventory->unit_cost;
            $newQty = $oldQty + $quantity;
            $newCost = (($oldQty * $oldCost) + ($quantity * $unitCost)) / $newQty;

            $this->inventoryRepo->update($inventory, [
                'quantity_on_hand' => $newQty,
                'unit_cost' => $newCost,
            ]);
        } else {
            // Create new inventory record
            $this->inventoryRepo->create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity_on_hand' => $quantity,
                'unit_cost' => $unitCost,
            ]);
        }
    }
}
