<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SupplierDelivery;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics and metrics
     * 
     * GET /api/dashboard
     */
    public function index()
    {
        $currentMonth = now()->format('Y-m');
        $currentYear = now()->year;

        $dashboard = [
            // Revenue metrics
            'revenue' => [
                'current_month' => $this->getCurrentMonthRevenue(),
                'last_month' => $this->getLastMonthRevenue(),
                'current_year' => $this->getCurrentYearRevenue(),
                'trend' => $this->getRevenueTrend(),
            ],

            // Outstanding receivables
            'receivables' => [
                'total_outstanding' => Invoice::where('balance', '>', 0)->sum('balance'),
                'total_invoices' => Invoice::where('balance', '>', 0)->count(),
                'overdue_amount' => Invoice::where('balance', '>', 0)
                    ->where('due_date', '<', now())
                    ->sum('balance'),
                'overdue_count' => Invoice::where('balance', '>', 0)
                    ->where('due_date', '<', now())
                    ->count(),
            ],

            // Low stock alerts
            'low_stock' => $this->getLowStockProducts(),

            // Recent activity
            'recent_invoices' => Invoice::with('customer')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(fn($inv) => [
                    'id' => $inv->id,
                    'invoice_number' => $inv->invoice_number,
                    'customer' => $inv->customer->name,
                    'total' => $inv->total,
                    'date' => $inv->invoice_date->format('Y-m-d'),
                ]),

            'recent_payments' => Payment::with('customer')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(fn($pay) => [
                    'id' => $pay->id,
                    'reference' => $pay->reference,
                    'customer' => $pay->customer->name,
                    'amount' => $pay->amount,
                    'date' => $pay->payment_date->format('Y-m-d'),
                ]),

            'pending_deliveries' => SupplierDelivery::with('supplier')
                ->where('status', 'pending')
                ->orderBy('delivery_date')
                ->limit(5)
                ->get()
                ->map(fn($del) => [
                    'id' => $del->id,
                    'delivery_number' => $del->delivery_number,
                    'supplier' => $del->supplier->name,
                    'date' => $del->delivery_date->format('Y-m-d'),
                ]),

            // Quick stats
            'quick_stats' => [
                'total_customers' => Customer::where('is_active', true)->count(),
                'total_products' => Product::where('is_active', true)->count(),
                'total_warehouses' => Warehouse::where('is_active', true)->count(),
                'invoices_this_month' => Invoice::whereYear('invoice_date', $currentYear)
                    ->whereMonth('invoice_date', now()->month)
                    ->count(),
                'payments_this_month' => Payment::whereYear('payment_date', $currentYear)
                    ->whereMonth('payment_date', now()->month)
                    ->count(),
            ],

            // Top customers (by revenue)
            'top_customers' => Invoice::select('customer_id', DB::raw('SUM(total) as total_sales'))
                ->with('customer')
                ->whereYear('invoice_date', $currentYear)
                ->groupBy('customer_id')
                ->orderByDesc('total_sales')
                ->limit(5)
                ->get()
                ->map(fn($item) => [
                    'customer' => $item->customer->name,
                    'total_sales' => $item->total_sales,
                ]),

            // Sales by month (current year)
            'monthly_sales' => Invoice::selectRaw('MONTH(invoice_date) as month, SUM(total) as total')
                ->whereYear('invoice_date', $currentYear)
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->mapWithKeys(fn($item) => [$item->month => $item->total]),
        ];

        return ApiResponse::success($dashboard, 'Dashboard data retrieved successfully');
    }

    private function getCurrentMonthRevenue(): float
    {
        return Invoice::whereYear('invoice_date', now()->year)
            ->whereMonth('invoice_date', now()->month)
            ->sum('total');
    }

    private function getLastMonthRevenue(): float
    {
        $lastMonth = now()->subMonth();
        return Invoice::whereYear('invoice_date', $lastMonth->year)
            ->whereMonth('invoice_date', $lastMonth->month)
            ->sum('total');
    }

    private function getCurrentYearRevenue(): float
    {
        return Invoice::whereYear('invoice_date', now()->year)->sum('total');
    }

    private function getRevenueTrend(): string
    {
        $current = $this->getCurrentMonthRevenue();
        $last = $this->getLastMonthRevenue();

        if ($last == 0) {
            return $current > 0 ? 'up' : 'neutral';
        }

        $percentChange = (($current - $last) / $last) * 100;

        if ($percentChange > 5) {
            return 'up';
        } elseif ($percentChange < -5) {
            return 'down';
        }

        return 'neutral';
    }

    private function getLowStockProducts(): array
    {
        return DB::table('inventory')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->join('warehouses', 'inventory.warehouse_id', '=', 'warehouses.id')
            ->select(
                'products.name as product_name',
                'products.sku',
                'warehouses.name as warehouse_name',
                'inventory.quantity',
                'products.reorder_level'
            )
            ->whereRaw('inventory.quantity <= products.reorder_level')
            ->where('products.is_active', true)
            ->orderBy('inventory.quantity')
            ->limit(10)
            ->get()
            ->toArray();
    }
}
