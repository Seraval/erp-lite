<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /**
     * Get audit trail logs
     * 
     * GET /api/audit-trails?user_id=&auditable_type=&action=&from_date=&to_date=&per_page=25
     */
    public function index(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'auditable_type' => 'nullable|string',
            'auditable_id' => 'nullable|integer',
            'action' => 'nullable|string|in:created,updated,deleted,payment_added,payment_removed',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = AuditTrail::with(['user', 'auditable']);

        // Filters
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('auditable_type')) {
            $query->where('auditable_type', 'like', '%' . $request->auditable_type . '%');
        }

        if ($request->has('auditable_id')) {
            $query->where('auditable_id', $request->auditable_id);
        }

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('created_at', '<=', $request->to_date . ' 23:59:59');
        }

        // Order by most recent first
        $query->orderBy('created_at', 'desc');

        $auditTrails = $query->paginate($request->per_page ?? 25);

        return ApiResponse::success([
            'data' => $auditTrails->items(),
            'pagination' => [
                'total' => $auditTrails->total(),
                'per_page' => $auditTrails->perPage(),
                'current_page' => $auditTrails->currentPage(),
                'last_page' => $auditTrails->lastPage(),
                'from' => $auditTrails->firstItem(),
                'to' => $auditTrails->lastItem(),
            ],
        ], 'Audit trails retrieved successfully');
    }

    /**
     * Get audit trail for specific record
     * 
     * GET /api/audit-trails/{model}/{id}
     */
    public function show(Request $request, string $model, int $id)
    {
        $modelClass = $this->getModelClass($model);

        if (!$modelClass) {
            return ApiResponse::error('Invalid model type', [], 400);
        }

        $auditTrails = AuditTrail::where('auditable_type', $modelClass)
            ->where('auditable_id', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return ApiResponse::success($auditTrails, 'Audit trails retrieved successfully');
    }

    /**
     * Get audit trail statistics
     * 
     * GET /api/audit-trails/statistics
     */
    public function statistics(Request $request)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $query = AuditTrail::query();

        if ($request->has('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('created_at', '<=', $request->to_date . ' 23:59:59');
        }

        $statistics = [
            'total_logs' => $query->count(),
            'by_action' => $query->clone()->selectRaw('action, COUNT(*) as count')
                ->groupBy('action')
                ->pluck('count', 'action'),
            'by_model' => $query->clone()->selectRaw('auditable_type, COUNT(*) as count')
                ->groupBy('auditable_type')
                ->pluck('count', 'auditable_type')
                ->mapWithKeys(function ($count, $type) {
                    return [class_basename($type) => $count];
                }),
            'by_user' => $query->clone()->selectRaw('user_id, COUNT(*) as count')
                ->whereNotNull('user_id')
                ->groupBy('user_id')
                ->with('user:id,name')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->user?->name ?? 'Unknown' => $item->count];
                }),
            'recent_activity' => $query->clone()->select('created_at', 'action', 'auditable_type')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'action' => $item->action,
                        'model' => class_basename($item->auditable_type),
                        'time' => $item->created_at->diffForHumans(),
                    ];
                }),
        ];

        return ApiResponse::success($statistics, 'Audit trail statistics retrieved successfully');
    }

    /**
     * Map model name to fully qualified class name
     */
    private function getModelClass(string $model): ?string
    {
        $models = [
            'invoice' => \App\Models\Invoice::class,
            'invoices' => \App\Models\Invoice::class,
            'payment' => \App\Models\Payment::class,
            'payments' => \App\Models\Payment::class,
            'inventory' => \App\Models\Inventory::class,
            'quotation' => \App\Models\Quotation::class,
            'quotations' => \App\Models\Quotation::class,
            'supplier-delivery' => \App\Models\SupplierDelivery::class,
            'supplier-deliveries' => \App\Models\SupplierDelivery::class,
            'customer' => \App\Models\Customer::class,
            'customers' => \App\Models\Customer::class,
            'product' => \App\Models\Product::class,
            'products' => \App\Models\Product::class,
            'warehouse' => \App\Models\Warehouse::class,
            'warehouses' => \App\Models\Warehouse::class,
        ];

        return $models[strtolower($model)] ?? null;
    }
}
