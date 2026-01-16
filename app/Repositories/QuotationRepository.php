<?php

namespace App\Repositories;

use App\Models\Quotation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class QuotationRepository extends BaseRepository
{
    public function __construct(Quotation $model)
    {
        $this->model = $model;
    }

    public function findWithRelations(int $id): ?Quotation
    {
        return $this->model->query()
            ->with(['customer', 'items.product', 'invoice'])
            ->find($id);
    }

    public function getPaginated(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->model->query()->with('customer');

        if (isset($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('quotation_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('quotation_date', '<=', $filters['date_to']);
        }

        return $query->orderBy('quotation_date', 'desc')->paginate($perPage);
    }

    public function generateQuotationNumber(): string
    {
        $lastQuotation = $this->model->query()
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $lastQuotation ? ((int) substr($lastQuotation->quotation_number, 4)) + 1 : 1;
        
        return 'QUO-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function createWithItems(array $data): Quotation
    {
        $items = $data['items'];
        unset($data['items']);

        $quotation = $this->create($data);

        foreach ($items as $item) {
            $quotation->items()->create($item);
        }

        return $quotation;
    }

    public function updateWithItems(Quotation $quotation, array $data): Quotation
    {
        if (isset($data['items'])) {
            $items = $data['items'];
            unset($data['items']);

            // Delete old items
            $quotation->items()->delete();

            // Create new items
            foreach ($items as $item) {
                $quotation->items()->create($item);
            }
        }

        $this->update($quotation, $data);

        return $quotation;
    }
}
