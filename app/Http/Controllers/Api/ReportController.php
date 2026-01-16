<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {
    }

    /**
     * Get customer statement of account
     * 
     * GET /api/reports/customer-statement/{customerId}?from_date=&to_date=
     */
    public function customerStatement(Request $request, int $customerId)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        $statement = $this->reportService->generateCustomerStatement(
            $customerId,
            $request->from_date,
            $request->to_date
        );

        return ApiResponse::success($statement, 'Customer statement generated successfully');
    }

    /**
     * Get monthly collection report with extended details
     * 
     * GET /api/reports/monthly-collections/{customerId}?month=&year=
     */
    public function monthlyCollections(Request $request, int $customerId)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $report = $this->reportService->generateMonthlyCollectionReport(
            $customerId,
            (int) $request->month,
            (int) $request->year
        );

        return ApiResponse::success($report, 'Monthly collection report generated successfully');
    }

    /**
     * Get outstanding receivables
     * 
     * GET /api/reports/outstanding-receivables?customer_id=
     */
    public function outstandingReceivables(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|integer|exists:customers,id',
        ]);

        $receivables = $this->reportService->getOutstandingReceivables(
            $request->customer_id
        );

        return ApiResponse::success(
            $receivables,
            'Outstanding receivables retrieved successfully',
            meta: [
                'total_outstanding' => $receivables->sum('balance'),
                'total_invoices' => $receivables->count(),
            ]
        );
    }

    /**
     * Get sales report per product
     * 
     * GET /api/reports/sales-per-product?from_date=&to_date=&product_id=&warehouse_id=
     */
    public function salesPerProduct(Request $request)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'product_id' => 'nullable|integer|exists:products,id',
            'warehouse_id' => 'nullable|integer|exists:warehouses,id',
        ]);

        $sales = $this->reportService->getSalesPerProduct(
            $request->from_date,
            $request->to_date,
            $request->product_id,
            $request->warehouse_id
        );

        return ApiResponse::success(
            $sales,
            'Sales per product report generated successfully',
            meta: [
                'total_sales' => $sales->sum('total_sales'),
                'total_quantity' => $sales->sum('total_quantity'),
            ]
        );
    }

    /**
     * Get sales report per customer
     * 
     * GET /api/reports/sales-per-customer?from_date=&to_date=&customer_id=
     */
    public function salesPerCustomer(Request $request)
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'customer_id' => 'nullable|integer|exists:customers,id',
        ]);

        $sales = $this->reportService->getSalesPerCustomer(
            $request->from_date,
            $request->to_date,
            $request->customer_id
        );

        return ApiResponse::success(
            $sales,
            'Sales per customer report generated successfully',
            meta: [
                'total_sales' => $sales->sum('total_sales'),
                'total_invoices' => $sales->sum('invoice_count'),
            ]
        );
    }

    /**
     * Get aging report (30/60/90 days)
     * 
     * GET /api/reports/aging?as_of_date=&customer_id=
     */
    public function agingReport(Request $request)
    {
        $request->validate([
            'as_of_date' => 'nullable|date',
            'customer_id' => 'nullable|integer|exists:customers,id',
        ]);

        $aging = $this->reportService->getAgingReport(
            $request->as_of_date,
            $request->customer_id
        );

        return ApiResponse::success(
            $aging,
            'Aging report generated successfully',
            meta: [
                'total_outstanding' => $aging->sum('total_outstanding'),
                'total_current' => $aging->sum('current'),
                'total_1_30' => $aging->sum('days_1_30'),
                'total_31_60' => $aging->sum('days_31_60'),
                'total_61_90' => $aging->sum('days_61_90'),
                'total_over_90' => $aging->sum('days_over_90'),
            ]
        );
    }

    /**
     * Get collections summary
     * 
     * GET /api/reports/collections-summary?month=&year=
     */
    public function collectionsSummary(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|between:1,12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $summary = $this->reportService->getCollectionsSummary(
            $request->month ? (int) $request->month : null,
            $request->year ? (int) $request->year : null
        );

        return ApiResponse::success($summary, 'Collections summary retrieved successfully');
    }
}
