<?php

namespace App\Repositories;

use App\Models\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model)
    {
        $this->model = $model;
    }

    public function findWithRelations(int $id): ?Invoice
    {
        return $this->model->query()
            ->with(['customer', 'warehouse', 'items.product', 'payments'])
            ->find($id);
    }

    public function getPaginated(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['customer', 'warehouse']);

        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['warehouse_id'])) {
            $query->where('warehouse_id', $filters['warehouse_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('invoice_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('invoice_date', '<=', $filters['date_to']);
        }

        if (isset($filters['search'])) {
            $query->where('invoice_number', 'like', "%{$filters['search']}%");
        }

        return $query->orderBy('invoice_date', 'desc')->paginate($perPage);
    }

    public function getOutstanding()
    {
        return $this->model->query()
            ->with('customer')
            ->where('balance', '>', 0)
            ->orderBy('due_date')
            ->get();
    }

    public function generateInvoiceNumber(): string
    {
        $lastInvoice = $this->model->query()
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $lastInvoice ? ((int) substr($lastInvoice->invoice_number, 4)) + 1 : 1;
        
        return 'INV-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
