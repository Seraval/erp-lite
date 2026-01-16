<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Quotation;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Generate customer statement of account for a date range
     *
     * @param int $customerId
     * @param string|null $fromDate
     * @param string|null $toDate
     * @return array
     */
    public function generateCustomerStatement(int $customerId, ?string $fromDate = null, ?string $toDate = null): array
    {
        // Get opening balance (invoices before start date minus payments before start date)
        $openingBalance = 0;
        if ($fromDate) {
            $totalInvoicesBefore = Invoice::where('customer_id', $customerId)
                ->where('invoice_date', '<', $fromDate)
                ->sum('total');
            
            $totalPaymentsBefore = Payment::where('customer_id', $customerId)
                ->where('payment_date', '<', $fromDate)
                ->sum('amount');
            
            $openingBalance = $totalInvoicesBefore - $totalPaymentsBefore;
        }

        // Get invoices within date range
        $invoicesQuery = Invoice::where('customer_id', $customerId)
            ->select('id', 'invoice_number as reference', 'invoice_date as date', 'total as amount', DB::raw("'invoice' as type"));
        
        if ($fromDate) {
            $invoicesQuery->where('invoice_date', '>=', $fromDate);
        }
        if ($toDate) {
            $invoicesQuery->where('invoice_date', '<=', $toDate);
        }

        // Get payments within date range
        $paymentsQuery = Payment::where('customer_id', $customerId)
            ->select('id', 'reference_number as reference', 'payment_date as date', 'amount', DB::raw("'payment' as type"));
        
        if ($fromDate) {
            $paymentsQuery->where('payment_date', '>=', $fromDate);
        }
        if ($toDate) {
            $paymentsQuery->where('payment_date', '<=', $toDate);
        }

        // Combine and sort transactions
        $transactions = $invoicesQuery->unionAll($paymentsQuery)
            ->orderBy('date')
            ->get()
            ->map(function ($transaction) use (&$runningBalance, $openingBalance) {
                static $balance;
                if ($balance === null) {
                    $balance = $openingBalance;
                }
                
                if ($transaction->type === 'invoice') {
                    $balance += $transaction->amount;
                    $transaction->debit = $transaction->amount;
                    $transaction->credit = 0;
                } else {
                    $balance -= $transaction->amount;
                    $transaction->debit = 0;
                    $transaction->credit = $transaction->amount;
                }
                
                $transaction->balance = $balance;
                return $transaction;
            });

        $closingBalance = $transactions->last()?->balance ?? $openingBalance;

        return [
            'customer_id' => $customerId,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'opening_balance' => $openingBalance,
            'transactions' => $transactions,
            'closing_balance' => $closingBalance,
        ];
    }

    /**
     * Generate monthly collection report with extended details
     *
     * @param int $customerId
     * @param int $month
     * @param int $year
     * @return array
     */
    public function generateMonthlyCollectionReport(int $customerId, int $month, int $year): array
    {
        // Get all invoices for the month
        $invoices = DB::table('invoices')
            ->select(
                DB::raw("'invoice' as type"),
                'invoice_number as reference',
                'invoice_date as date',
                DB::raw('CAST(total AS DECIMAL(10,2)) as total')
            )
            ->where('customer_id', $customerId)
            ->whereYear('invoice_date', $year)
            ->whereMonth('invoice_date', $month);

        // Get all quotations for the month
        $quotations = DB::table('quotations')
            ->select(
                DB::raw("'quotation' as type"),
                'quotation_number as reference',
                'quotation_date as date',
                DB::raw('CAST(total AS DECIMAL(10,2)) as total')
            )
            ->where('customer_id', $customerId)
            ->whereYear('quotation_date', $year)
            ->whereMonth('quotation_date', $month);

        // Combine items and convert total to float
        $items = $invoices->unionAll($quotations)
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                $item->total = (float) $item->total;
                return $item;
            });

        // Calculate totals
        $totalInvoiced = (float) Invoice::where('customer_id', $customerId)
            ->whereYear('invoice_date', $year)
            ->whereMonth('invoice_date', $month)
            ->sum('total');

        $totalQuoted = (float) Quotation::where('customer_id', $customerId)
            ->whereYear('quotation_date', $year)
            ->whereMonth('quotation_date', $month)
            ->sum('total');

        $totalCollected = (float) Payment::where('customer_id', $customerId)
            ->whereYear('payment_date', $year)
            ->whereMonth('payment_date', $month)
            ->sum('amount');

        return [
            'customer_id' => $customerId,
            'year' => $year,
            'month' => $month,
            'items' => $items,
            'total_invoiced' => $totalInvoiced,
            'total_quoted' => $totalQuoted,
            'total_invoiced_and_quoted' => $totalInvoiced + $totalQuoted,
            'total_collected' => $totalCollected,
        ];
    }

    /**
     * Get all outstanding receivables (unpaid/partial invoices)
     *
     * @param int|null $customerId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getOutstandingReceivables(?int $customerId = null)
    {
        $query = Invoice::where('balance', '>', 0)
            ->with(['customer', 'warehouse'])
            ->select([
                'id',
                'invoice_number',
                'customer_id',
                'warehouse_id',
                'invoice_date',
                'due_date',
                'total',
                'balance',
                DB::raw('(total - balance) as paid'),
                DB::raw('DATEDIFF(NOW(), due_date) as days_overdue')
            ])
            ->orderBy('due_date', 'asc');

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->get();
    }

    /**
     * Generate sales report per product
     *
     * @param string|null $fromDate
     * @param string|null $toDate
     * @param int|null $productId
     * @param int|null $warehouseId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSalesPerProduct(?string $fromDate = null, ?string $toDate = null, ?int $productId = null, ?int $warehouseId = null)
    {
        $query = InvoiceItem::query()
            ->select([
                'product_id',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(line_total) as total_sales'),
                DB::raw('COUNT(DISTINCT invoice_id) as invoice_count'),
                DB::raw('AVG(unit_price) as avg_price')
            ])
            ->with('product')
            ->groupBy('product_id');

        // Join with invoices for date and warehouse filtering
        $query->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id');

        if ($fromDate) {
            $query->where('invoices.invoice_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->where('invoices.invoice_date', '<=', $toDate);
        }
        if ($productId) {
            $query->where('invoice_items.product_id', $productId);
        }
        if ($warehouseId) {
            $query->where('invoices.warehouse_id', $warehouseId);
        }

        return $query->orderByDesc('total_sales')->get();
    }

    /**
     * Generate sales report per customer
     *
     * @param string|null $fromDate
     * @param string|null $toDate
     * @param int|null $customerId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSalesPerCustomer(?string $fromDate = null, ?string $toDate = null, ?int $customerId = null)
    {
        $query = Invoice::query()
            ->select([
                'customer_id',
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('SUM(total) as total_sales'),
                DB::raw('SUM(balance) as total_outstanding'),
                DB::raw('AVG(total) as avg_invoice_amount')
            ])
            ->with('customer')
            ->groupBy('customer_id');

        if ($fromDate) {
            $query->where('invoice_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->where('invoice_date', '<=', $toDate);
        }
        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->orderByDesc('total_sales')->get();
    }

    /**
     * Generate aging report (30/60/90 days)
     *
     * @param string|null $asOfDate
     * @param int|null $customerId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAgingReport(?string $asOfDate = null, ?int $customerId = null)
    {
        $asOfDate = $asOfDate ?? now()->toDateString();

        $query = Invoice::where('balance', '>', 0)
            ->select([
                'customer_id',
                DB::raw("SUM(CASE WHEN DATEDIFF('{$asOfDate}', due_date) <= 0 THEN balance ELSE 0 END) as current"),
                DB::raw("SUM(CASE WHEN DATEDIFF('{$asOfDate}', due_date) BETWEEN 1 AND 30 THEN balance ELSE 0 END) as days_1_30"),
                DB::raw("SUM(CASE WHEN DATEDIFF('{$asOfDate}', due_date) BETWEEN 31 AND 60 THEN balance ELSE 0 END) as days_31_60"),
                DB::raw("SUM(CASE WHEN DATEDIFF('{$asOfDate}', due_date) BETWEEN 61 AND 90 THEN balance ELSE 0 END) as days_61_90"),
                DB::raw("SUM(CASE WHEN DATEDIFF('{$asOfDate}', due_date) > 90 THEN balance ELSE 0 END) as days_over_90"),
                DB::raw("SUM(balance) as total_outstanding")
            ])
            ->with('customer')
            ->groupBy('customer_id');

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->orderByDesc('total_outstanding')->get();
    }

    /**
     * Get summary statistics for all collections
     *
     * @param int|null $month
     * @param int|null $year
     * @return array
     */
    public function getCollectionsSummary(?int $month = null, ?int $year = null): array
    {
        $query = Payment::query();

        if ($year) {
            $query->whereYear('payment_date', $year);
        }
        if ($month) {
            $query->whereMonth('payment_date', $month);
        }

        $summary = $query->selectRaw('
            COUNT(*) as total_payments,
            SUM(amount) as total_collected,
            AVG(amount) as avg_payment,
            payment_method,
            COUNT(DISTINCT customer_id) as unique_customers
        ')
        ->groupBy('payment_method')
        ->get();

        return [
            'summary_by_method' => $summary,
            'grand_total' => $summary->sum('total_collected'),
            'total_transactions' => $summary->sum('total_payments'),
        ];
    }
}
