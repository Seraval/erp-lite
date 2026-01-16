<?php

namespace App\Repositories;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PaymentRepository extends BaseRepository
{
    public function __construct(Payment $model)
    {
        $this->model = $model;
    }

    public function findWithRelations(int $id): ?Payment
    {
        return $this->model->query()
            ->with(['invoice', 'customer', 'creator'])
            ->find($id);
    }

    public function getPaginated(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['invoice', 'customer', 'creator']);

        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['invoice_id'])) {
            $query->where('invoice_id', $filters['invoice_id']);
        }

        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (isset($filters['date_from'])) {
            $query->where('payment_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('payment_date', '<=', $filters['date_to']);
        }

        return $query->orderBy('payment_date', 'desc')->paginate($perPage);
    }

    public function getByInvoice(int $invoiceId)
    {
        return $this->model->query()
            ->where('invoice_id', $invoiceId)
            ->orderBy('payment_date')
            ->get();
    }
}
