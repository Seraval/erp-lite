<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add performance optimization indexes to existing tables
     */
    public function up(): void
    {
        // Invoices - frequently queried by date, customer, warehouse, status
        Schema::table('invoices', function (Blueprint $table) {
            $table->index('invoice_date');
            $table->index('due_date');
            $table->index('balance'); // For outstanding receivables
            $table->index(['customer_id', 'invoice_date']); // Composite for customer reports
            $table->index(['warehouse_id', 'invoice_date']); // Composite for warehouse reports
        });

        // Payments - frequently queried by date, customer, payment method
        Schema::table('payments', function (Blueprint $table) {
            $table->index('payment_date');
            $table->index('payment_method');
            $table->index(['customer_id', 'payment_date']); // Composite for collection reports
        });

        // Quotations - frequently queried by status, customer, date
        Schema::table('quotations', function (Blueprint $table) {
            $table->index('quotation_date');
            $table->index('expiry_date');
            $table->index('status');
            $table->index(['customer_id', 'status']); // Composite for customer quotations
        });

        // Invoice Items - frequently joined and filtered by product
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->index('product_id');
        });

        // Quotation Items - frequently joined and filtered by product
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->index('product_id');
        });

        // Supplier Deliveries - frequently queried by date, status, supplier
        Schema::table('supplier_deliveries', function (Blueprint $table) {
            $table->index('delivery_date');
            $table->index('status');
            $table->index(['supplier_id', 'status']); // Composite for supplier pending deliveries
        });

        // Supplier Delivery Items - frequently joined by product
        Schema::table('supplier_delivery_items', function (Blueprint $table) {
            $table->index('product_id');
        });

        // Products - frequently searched by SKU, name, status
        Schema::table('products', function (Blueprint $table) {
            $table->index('sku');
            $table->index('is_active');
        });

        // Customers - frequently searched by email, status
        Schema::table('customers', function (Blueprint $table) {
            $table->index('email');
            $table->index('is_active');
        });

        // Suppliers - frequently searched by status
        Schema::table('suppliers', function (Blueprint $table) {
            $table->index('is_active');
        });

        // Warehouses - frequently searched by status
        Schema::table('warehouses', function (Blueprint $table) {
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['invoice_date']);
            $table->dropIndex(['due_date']);
            $table->dropIndex(['balance']);
            $table->dropIndex(['customer_id', 'invoice_date']);
            $table->dropIndex(['warehouse_id', 'invoice_date']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['payment_date']);
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['customer_id', 'payment_date']);
        });

        Schema::table('quotations', function (Blueprint $table) {
            $table->dropIndex(['quotation_date']);
            $table->dropIndex(['expiry_date']);
            $table->dropIndex(['status']);
            $table->dropIndex(['customer_id', 'status']);
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
        });

        Schema::table('quotation_items', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
        });

        Schema::table('supplier_deliveries', function (Blueprint $table) {
            $table->dropIndex(['delivery_date']);
            $table->dropIndex(['status']);
            $table->dropIndex(['supplier_id', 'status']);
        });

        Schema::table('supplier_delivery_items', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['sku']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['email']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('warehouses', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });
    }
};
