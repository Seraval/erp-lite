<?php

namespace App\Repositories;

use App\Models\Inventory;

class InventoryRepository extends BaseRepository
{
    public function __construct(Inventory $model)
    {
        $this->model = $model;
    }

    public function findByProductAndWarehouse(int $productId, int $warehouseId): ?Inventory
    {
        return $this->model->query()
            ->where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();
    }

    public function getByWarehouse(int $warehouseId)
    {
        return $this->model->query()
            ->with('product')
            ->where('warehouse_id', $warehouseId)
            ->get();
    }

    public function updateStock(int $productId, int $warehouseId, int $quantity): void
    {
        $inventory = $this->findByProductAndWarehouse($productId, $warehouseId);

        if ($inventory) {
            $inventory->update(['quantity_on_hand' => $inventory->quantity_on_hand + $quantity]);
        } else {
            $this->create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity_on_hand' => max(0, $quantity),
            ]);
        }
    }
}
