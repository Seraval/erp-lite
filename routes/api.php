<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\MeController;
use App\Http\Controllers\Api\AuditTrailController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\QuotationController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\SupplierDeliveryController;
use App\Http\Controllers\Api\WarehouseController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/login', [LoginController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [LogoutController::class, 'logout']);
    Route::get('/auth/me', MeController::class);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Resource routes
    Route::apiResource('warehouses', WarehouseController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('quotations', QuotationController::class);
    Route::post('quotations/{quotation}/convert', [QuotationController::class, 'convertToInvoice']);
    Route::apiResource('invoices', InvoiceController::class);
    Route::apiResource('payments', PaymentController::class)->except(['update']);
    
    // Phase 2: Supplier deliveries
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('supplier-deliveries', SupplierDeliveryController::class)->parameters([
        'supplier-deliveries' => 'supplier_delivery'
    ]);
    Route::post('supplier-deliveries/{supplier_delivery}/confirm', [SupplierDeliveryController::class, 'confirm']);
    Route::post('supplier-deliveries/{supplier_delivery}/cancel', [SupplierDeliveryController::class, 'cancel']);
    
    // Phase 4: Reports
    Route::prefix('reports')->group(function () {
        Route::get('customer-statement/{customer}', [ReportController::class, 'customerStatement']);
        Route::get('monthly-collections/{customer}', [ReportController::class, 'monthlyCollections']);
        Route::get('outstanding-receivables', [ReportController::class, 'outstandingReceivables']);
        Route::get('sales-per-product', [ReportController::class, 'salesPerProduct']);
        Route::get('sales-per-customer', [ReportController::class, 'salesPerCustomer']);
        Route::get('aging', [ReportController::class, 'agingReport']);
        Route::get('collections-summary', [ReportController::class, 'collectionsSummary']);
    });
    
    // Phase 5: Audit Trail (Admin only)
    Route::prefix('audit-trails')->group(function () {
        Route::get('/', [AuditTrailController::class, 'index']);
        Route::get('statistics', [AuditTrailController::class, 'statistics']);
        Route::get('{model}/{id}', [AuditTrailController::class, 'show']);
    });
});
