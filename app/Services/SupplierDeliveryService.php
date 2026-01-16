<?php

namespace App\Services;

use App\Models\SupplierDelivery;
use App\Models\SupplierDeliveryItem;
use App\Repositories\SupplierDeliveryRepository;
use Illuminate\Support\Facades\DB;

class SupplierDeliveryService
{
    public function __construct(
        protected SupplierDeliveryRepository $deliveryRepo,
        protected InventoryService $inventoryService
    ) {}

    public function createDelivery(array $data): SupplierDelivery
    {
        DB::beginTransaction();
        try {
            // Generate delivery number if not provided
            if (empty($data['delivery_number'])) {
                $data['delivery_number'] = $this->deliveryRepo->generateDeliveryNumber();
            }

            // Set creator
            $data['created_by'] = auth()->id();

            // Calculate total
            $data['total_amount'] = collect($data['items'])->sum('subtotal');

            // Create delivery
            $delivery = $this->deliveryRepo->create($data);

            // Create delivery items
            foreach ($data['items'] as $item) {
                $item['supplier_delivery_id'] = $delivery->id;
                SupplierDeliveryItem::create($item);
            }

            DB::commit();
            return $delivery->load(['supplier', 'warehouse', 'items.product']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateDelivery(SupplierDelivery $delivery, array $data): SupplierDelivery
    {
        if ($delivery->status === 'confirmed') {
            throw new \Exception('Cannot update confirmed delivery');
        }

        DB::beginTransaction();
        try {
            // Recalculate total if items changed
            if (isset($data['items'])) {
                $data['total_amount'] = collect($data['items'])->sum('subtotal');

                // Delete old items
                $delivery->items()->delete();

                // Create new items
                foreach ($data['items'] as $item) {
                    $item['supplier_delivery_id'] = $delivery->id;
                    SupplierDeliveryItem::create($item);
                }
            }

            $delivery = $this->deliveryRepo->update($delivery, $data);

            DB::commit();
            return $delivery;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function confirmDelivery(SupplierDelivery $delivery): SupplierDelivery
    {
        if ($delivery->status === 'confirmed') {
            throw new \Exception('Delivery already confirmed');
        }

        if ($delivery->status === 'cancelled') {
            throw new \Exception('Cannot confirm cancelled delivery');
        }

        DB::beginTransaction();
        try {
            // Update inventory for each item
            foreach ($delivery->items as $item) {
                $this->inventoryService->increaseStock(
                    productId: $item->product_id,
                    warehouseId: $delivery->warehouse_id,
                    quantity: $item->quantity,
                    unitCost: $item->unit_cost
                );
            }

            // Mark delivery as confirmed
            $delivery->update([
                'status' => 'confirmed',
                'confirmed_by' => auth()->id(),
                'confirmed_at' => now(),
            ]);

            DB::commit();
            return $delivery->fresh(['supplier', 'warehouse', 'items.product', 'confirmer']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function cancelDelivery(SupplierDelivery $delivery): SupplierDelivery
    {
        if ($delivery->status === 'confirmed') {
            throw new \Exception('Cannot cancel confirmed delivery. Please create stock adjustment instead.');
        }

        $delivery->update(['status' => 'cancelled']);
        return $delivery->fresh();
    }

    public function deleteDelivery(SupplierDelivery $delivery): bool
    {
        if ($delivery->status === 'confirmed') {
            throw new \Exception('Cannot delete confirmed delivery');
        }

        return $this->deliveryRepo->delete($delivery);
    }
}
