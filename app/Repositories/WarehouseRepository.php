<?php

namespace App\Repositories;

use App\Models\Warehouse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WarehouseRepository extends BaseRepository
{
    public function __construct(Warehouse $model)
    {
        $this->model = $model;
    }

    public function getActive()
    {
        return $this->model->query()->where('is_active', true)->get();
    }

    public function findByCode(string $code): ?Warehouse
    {
        return $this->model->query()->where('code', $code)->first();
    }

    public function getPaginated(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('code', 'like', "%{$filters['search']}%");
            });
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->orderBy('name')->paginate($perPage);
    }
}
