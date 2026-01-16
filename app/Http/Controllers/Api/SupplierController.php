<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use App\Repositories\SupplierRepository;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        protected SupplierRepository $supplierRepo
    ) {
        $this->authorizeResource(Supplier::class);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'city']);
        $suppliers = $this->supplierRepo->paginate($filters, $request->per_page ?? 25);

        return ApiResponse::success(
            SupplierResource::collection($suppliers)->response()->getData(true),
            'Suppliers retrieved successfully'
        );
    }

    public function store(StoreSupplierRequest $request)
    {
        $supplier = $this->supplierRepo->create($request->validated());

        return ApiResponse::created(
            new SupplierResource($supplier),
            'Supplier created successfully'
        );
    }

    public function show(Supplier $supplier)
    {
        return ApiResponse::success(
            new SupplierResource($supplier),
            'Supplier retrieved successfully'
        );
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $supplier = $this->supplierRepo->update($supplier, $request->validated());

        return ApiResponse::success(
            new SupplierResource($supplier),
            'Supplier updated successfully'
        );
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->deliveries()->exists()) {
            return ApiResponse::error(
                'Cannot delete supplier with existing deliveries',
                [],
                422
            );
        }

        $this->supplierRepo->delete($supplier);

        return ApiResponse::success(null, 'Supplier deleted successfully');
    }
}
