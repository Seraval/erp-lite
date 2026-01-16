# GitHub Copilot Instructions for ERP-lite

## Project Overview

Laravel 12+ multi-warehouse supplier ERP system with REST API backend (planned Vue.js SPA frontend). Manages inventory, supplier deliveries, customer quotations, invoices, and payment collections with comprehensive audit trails.

**Stack:** Laravel 12 (PHP 8.2+), MySQL 8+, Vite 7, Tailwind CSS 4, Vue.js 3 (planned)

## Architecture Patterns

### Backend Structure (Repository-Service Pattern)

```
Controller (thin) → FormRequest (validation) → Service (business logic) 
  → Repository (data access) → Model (Eloquent) → Database
```

**Key principle:** Controllers delegate to services, never contain business logic. Services orchestrate repositories and other services.

**Example pattern:**
```php
// InvoiceService.php - wrap multi-step operations in DB transactions
public function createInvoice(array $data): Invoice {
    DB::beginTransaction();
    try {
        $this->inventoryService->validateStock($data['items']);
        $invoice = $this->invoiceRepo->create($data);
        $this->inventoryService->deductStock($invoice);
        $this->auditService->log($invoice, 'created');
        DB::commit();
        return $invoice;
    } catch (\Exception $e) {
        DB::rollBack();
        throw $e;
    }
}
```

### Standard API Response Format

Use `ApiResponse` helper for consistency:
```php
// Success
ApiResponse::success($data, $message, $meta);
// Error
ApiResponse::error($message, $errors, $statusCode);
```

### Observer Pattern for Audit Trails

All critical models (Invoice, Payment, Inventory) use observers to auto-log changes. See `app/Observers/`.

## Critical Business Rules

⚠️ **These must NEVER be violated:**

1. **Invoice Deletion:** Blocked if `invoice->payments()->count() > 0`
2. **Inventory Impact:**
   - Quotations: NO inventory change
   - Invoices: REDUCE inventory on creation
   - Payments: NO inventory change
   - Supplier deliveries: INCREASE inventory on confirmation
3. **Stock Validation:** Prevent invoice creation if `quantity > available_stock`
4. **Partial Payments:** Allowed, validate `payment.amount <= invoice.balance`
5. **Invoice Status:** Auto-calculated from `balance` (unpaid/partial/paid)

## Database Conventions

- **Composite unique keys:** `inventory` table uses `UNIQUE(product_id, warehouse_id)`
- **Soft deletes:** NOT used - hard deletes with cascade constraints
- **Indexes:** Create on all foreign keys, date fields, status enums
- **Enums:** Use backed enums in `app/Enums/` (InvoiceStatus, PaymentMethod, etc.)

## Development Workflow

### Setup Commands
```bash
composer setup           # Fresh install (copies .env, runs migrations, builds assets)
composer dev            # Concurrent dev servers (Laravel, queue, logs, Vite)
composer test           # Run PHPUnit tests
php artisan migrate     # Run migrations
php artisan pint        # Format code (Laravel Pint)
```

### Running Development Server
Use `composer dev` - runs 4 concurrent processes:
- Laravel server (localhost:8000)
- Queue worker
- Log viewer (Laravel Pail)
- Vite dev server

### Testing Strategy
- Feature tests for API endpoints (tests/Feature/)
- Unit tests for services/repositories (tests/Unit/)
- Always test business rule violations (insufficient stock, payment > balance, etc.)

## File Organization

### Backend (Laravel)
- **Controllers:** `app/Http/Controllers/Api/` - thin, 5-10 lines max
- **Requests:** `app/Http/Requests/` - validation only
- **Resources:** `app/Http/Resources/` - response transformers
- **Services:** `app/Services/` - all business logic
- **Repositories:** `app/Repositories/` - query builders, data access
- **Models:** `app/Models/` - relationships, accessors/mutators only
- **Observers:** `app/Observers/` - auto-audit logging
- **Policies:** `app/Policies/` - authorization rules
- **Enums:** `app/Enums/` - backed enums for type safety
- **Exceptions:** `app/Exceptions/` - custom exceptions with context

### Frontend (Vue.js - Planned Architecture)
- **Views:** `resources/js/views/` - page components
- **Components:** `resources/js/components/` - reusable UI
- **Stores:** `resources/js/stores/` - Pinia state management
- **Services:** `resources/js/services/` - API calls (Axios)
- **Composables:** `resources/js/composables/` - reusable logic

## Key Migrations & Relationships

See `PRD.md` section 4 for complete schema. Critical relationships:
- Invoice hasMany InvoiceItems
- Invoice hasMany Payments
- Invoice belongsTo Customer, Warehouse
- Inventory unique on (product_id, warehouse_id)
- AuditTrail polymorphic (auditable_type, auditable_id)

## Code Style

- **PHP:** Laravel Pint defaults (PSR-12 based)
- **Eloquent:** Use `query()` for clarity: `Invoice::query()->where(...)`
- **Routes:** Prefix all API routes with `/api/`, use resource controllers
- **Naming:** `snake_case` for DB, `camelCase` for JS/Vue, `PascalCase` for classes
- **Dependencies:** Constructor injection, never use facades in services

## Common Queries

### Monthly Collections Report (Extended)
```php
// Get items + totals for customer in specific month
$items = DB::table('invoices')
    ->select(DB::raw("'invoice' as type"), 'invoice_number as reference', 'invoice_date as date', 'total')
    ->where('customer_id', $customerId)
    ->whereYear('invoice_date', $year)->whereMonth('invoice_date', $month)
    ->unionAll(DB::table('quotations')->select(...)) // same structure
    ->orderBy('date')->get();

$totals = [
    'total_collected' => Payment::whereCustomer($id)->whereYear(...)->sum('amount'),
    'total_invoiced_and_quoted' => /* sum of invoices + quotations */
];
```

### Prevent N+1 Queries
Always eager load relationships:
```php
Invoice::with(['customer', 'items.product', 'payments'])->paginate(25);
```

## Error Handling

Throw domain-specific exceptions from services:
```php
// app/Exceptions/InsufficientStockException.php
throw new InsufficientStockException("Insufficient stock for product {$product->sku}");
```

Handle in controller or global handler:
```php
catch (InsufficientStockException $e) {
    return ApiResponse::error($e->getMessage(), [], 422);
}
```

## Security Checklist

- ✅ Use FormRequest for all input validation
- ✅ Apply Laravel Sanctum middleware to API routes
- ✅ Implement Policies for resource authorization
- ✅ Rate limit auth endpoints (5 attempts/minute)
- ✅ Log security-sensitive actions in audit_trails

## Deployment Notes

- Run `php artisan config:cache` and `php artisan route:cache` in production
- Use queue workers for background jobs: `php artisan queue:work --tries=3`
- Database: MySQL 8+ required, configure proper indexes (see PRD section 2.6.1)

## Documentation References

- **Architecture & Data Flow:** See `PRD.md` sections 2.1-2.4
- **Business Rules:** `PRD.md` section 5
- **API Endpoints:** `PRD.md` section 11
- **Database Schema:** `PRD.md` section 4
- **Sample Workflows:** `PRD.md` Appendix
