<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWarehouseRequest;
use App\Http\Requests\UpdateWarehouseRequest;
use App\Http\Resources\WarehouseResource;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Warehouse::class, 'warehouse');
    }

    public function index(Request $request)
    {
        $warehouses = Warehouse::query()
            ->when($request->is_active, fn($q) => $q->where('is_active', true))
            ->when($request->search, fn($q) => 
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
            )
            ->paginate($request->per_page ?? 25);

        return ApiResponse::success(WarehouseResource::collection($warehouses), meta: [
            'total' => $warehouses->total(),
            'per_page' => $warehouses->perPage(),
            'current_page' => $warehouses->currentPage(),
        ]);
    }

    public function store(StoreWarehouseRequest $request)
    {
        $warehouse = Warehouse::create($request->validated());
        return ApiResponse::created(new WarehouseResource($warehouse), 'Warehouse created successfully');
    }

    public function show(Warehouse $warehouse)
    {
        return ApiResponse::success(new WarehouseResource($warehouse));
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse)
    {
        $warehouse->update($request->validated());
        return ApiResponse::success(new WarehouseResource($warehouse), 'Warehouse updated successfully');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return ApiResponse::success(null, 'Warehouse deleted successfully');
    }
}
