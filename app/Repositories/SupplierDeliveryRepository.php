<?php

namespace App\Repositories;

use App\Models\SupplierDelivery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SupplierDeliveryRepository
{
    public function __construct(
        protected SupplierDelivery $model
    ) {}

    public function paginate(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['supplier', 'warehouse'])
            ->withCount('items');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('delivery_number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['supplier_id'])) {
            $query->where('supplier_id', $filters['supplier_id']);
        }

        if (!empty($filters['warehouse_id'])) {
            $query->where('warehouse_id', $filters['warehouse_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('delivery_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('delivery_date', '<=', $filters['date_to']);
        }

        return $query->latest('delivery_date')->paginate($perPage);
    }

    public function all(): Collection
    {
        return $this->model->with(['supplier', 'warehouse'])->get();
    }

    public function findOrFail(int $id): SupplierDelivery
    {
        return $this->model->with(['supplier', 'warehouse', 'items.product'])->findOrFail($id);
    }

    public function create(array $data): SupplierDelivery
    {
        return $this->model->create($data);
    }

    public function update(SupplierDelivery $delivery, array $data): SupplierDelivery
    {
        $delivery->update($data);
        return $delivery->fresh(['supplier', 'warehouse', 'items.product']);
    }

    public function delete(SupplierDelivery $delivery): bool
    {
        return $delivery->delete();
    }

    public function generateDeliveryNumber(): string
    {
        $prefix = 'SD-' . date('Ymd');
        $lastDelivery = $this->model
            ->where('delivery_number', 'like', "{$prefix}%")
            ->latest('id')
            ->first();

        if (!$lastDelivery) {
            return "{$prefix}-0001";
        }

        $lastNumber = (int) substr($lastDelivery->delivery_number, -4);
        return $prefix . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
