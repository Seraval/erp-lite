<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierDeliveryRequest;
use App\Http\Requests\UpdateSupplierDeliveryRequest;
use App\Http\Resources\SupplierDeliveryResource;
use App\Models\SupplierDelivery;
use App\Repositories\SupplierDeliveryRepository;
use App\Services\SupplierDeliveryService;
use Illuminate\Http\Request;

class SupplierDeliveryController extends Controller
{
    public function __construct(
        protected SupplierDeliveryRepository $deliveryRepo,
        protected SupplierDeliveryService $deliveryService
    ) {
        $this->authorizeResource(SupplierDelivery::class, 'supplier_delivery');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'supplier_id', 'warehouse_id', 'date_from', 'date_to']);
        $deliveries = $this->deliveryRepo->paginate($filters, $request->per_page ?? 25);

        return ApiResponse::success(
            SupplierDeliveryResource::collection($deliveries)->response()->getData(true),
            'Supplier deliveries retrieved successfully'
        );
    }

    public function store(StoreSupplierDeliveryRequest $request)
    {
        $delivery = $this->deliveryService->createDelivery($request->validated());

        return ApiResponse::created(
            new SupplierDeliveryResource($delivery),
            'Supplier delivery created successfully'
        );
    }

    public function show(SupplierDelivery $supplierDelivery)
    {
        return ApiResponse::success(
            new SupplierDeliveryResource($supplierDelivery->load(['supplier', 'warehouse', 'items.product', 'creator', 'confirmer'])),
            'Supplier delivery retrieved successfully'
        );
    }

    public function update(UpdateSupplierDeliveryRequest $request, SupplierDelivery $supplierDelivery)
    {
        try {
            $delivery = $this->deliveryService->updateDelivery($supplierDelivery, $request->validated());

            return ApiResponse::success(
                new SupplierDeliveryResource($delivery),
                'Supplier delivery updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), [], 422);
        }
    }

    public function destroy(SupplierDelivery $supplierDelivery)
    {
        try {
            $this->deliveryService->deleteDelivery($supplierDelivery);

            return ApiResponse::success(null, 'Supplier delivery deleted successfully');
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), [], 422);
        }
    }

    public function confirm(SupplierDelivery $supplierDelivery)
    {
        $this->authorize('confirm', $supplierDelivery);

        try {
            $delivery = $this->deliveryService->confirmDelivery($supplierDelivery);

            return ApiResponse::success(
                new SupplierDeliveryResource($delivery),
                'Supplier delivery confirmed and inventory updated successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), [], 422);
        }
    }

    public function cancel(SupplierDelivery $supplierDelivery)
    {
        $this->authorize('cancel', $supplierDelivery);

        try {
            $delivery = $this->deliveryService->cancelDelivery($supplierDelivery);

            return ApiResponse::success(
                new SupplierDeliveryResource($delivery),
                'Supplier delivery cancelled successfully'
            );
        } catch (\Exception $e) {
            return ApiResponse::error($e->getMessage(), [], 422);
        }
    }
}
