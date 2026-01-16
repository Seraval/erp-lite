<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\MeController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\QuotationController;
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
    
    // Resource routes
    Route::apiResource('warehouses', WarehouseController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('quotations', QuotationController::class);
    Route::apiResource('invoices', InvoiceController::class);
    Route::apiResource('payments', PaymentController::class)->except(['update']);
    
    // Phase 2: Supplier deliveries
    Route::apiResource('suppliers', SupplierController::class);
    Route::apiResource('supplier-deliveries', SupplierDeliveryController::class)->parameters([
        'supplier-deliveries' => 'supplier_delivery'
    ]);
    Route::post('supplier-deliveries/{supplier_delivery}/confirm', [SupplierDeliveryController::class, 'confirm']);
    Route::post('supplier-deliveries/{supplier_delivery}/cancel', [SupplierDeliveryController::class, 'cancel']);
});
