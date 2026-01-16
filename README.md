# ERP-lite

> Multi-warehouse supplier ERP system built with Laravel 12 + Vue.js 3

[![Laravel](https://img.shields.io/badge/Laravel-12-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## 🎉 Phase 2: Core Modules - COMPLETE!

**Phase 1:** 60+ files | 32 API endpoints | Full authentication  
**Phase 2:** 40+ API endpoints | Complete CRUD for all core modules  

See [PHASE2_COMPLETE.md](PHASE2_COMPLETE.md) for detailed documentation.

## About ERP-lite

A comprehensive multi-warehouse supplier ERP system for managing inventory, supplier deliveries, customer quotations, invoices, and payment collections with complete audit trails.

**Tech Stack:**
- **Backend:** Laravel 12 (PHP 8.2+), MySQL 8+
- **Frontend:** Vue.js 3, Vite 7, Tailwind CSS 4
- **Authentication:** Laravel Sanctum (Token-based SPA auth)
- **Architecture:** Repository-Service Pattern

## Features

### ✅ Phase 1 - Complete
- ✅ **Authentication:** Login/logout with Laravel Sanctum tokens
- ✅ **Warehouses:** CRUD operations with code validation
- ✅ **Products:** SKU management, multi-warehouse inventory tracking
- ✅ **Customers:** Contact management with credit limits
- ✅ **Quotations:** Generate quotations with line items
- ✅ **Invoices:** Create invoices with automatic inventory deduction
- ✅ **Payments:** Record payments with invoice balance tracking
- ✅ **Audit Trails:** Automatic logging of critical operations
- ✅ **Authorization:** Role-based access control (Admin/User)

### ✅ Phase 2 - Complete
- ✅ **Supplier Management:** Full CRUD with search and filtering
- ✅ **Supplier Deliveries:** Multi-item deliveries with inventory updates
- ✅ **Delivery Confirmation:** Workflow to increase inventory on confirmation
- ✅ **Vue.js 3 SPA:** Modern, responsive frontend with Tailwind CSS
- ✅ **Data Tables:** Pagination, search, and advanced filtering
- ✅ **Modal Forms:** Create/edit with dynamic line items

### 🚧 Phase 3 - Planned
- [ ] Quotations UI (convert to invoice)
- [ ] Invoices UI (with inventory validation)
- [ ] Payments UI (link to invoices)
- [ ] Business rules enforcement

### 🚧 Phase 4 - Planned
- [ ] Inventory reports (stock levels, movement)
- [ ] Customer reports (outstanding balance, payment history)
- [ ] Sales reports (monthly collections)
- [ ] Aging reports (30/60/90 days)

## Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js 18+ & npm

### Installation

```bash
# Clone repository
git clone <repository-url>
cd erp-lite

# Install dependencies & setup
composer setup

# Start development servers (Laravel + Vite + Queue + Logs)
composer dev
```

The `composer setup` command will:
1. Copy `.env.example` to `.env`
2. Install PHP dependencies
3. Generate application key
4. Run database migrations
5. Seed test users
6. Install npm packages
7. Build frontend assets

### Test Credentials

```
Admin Account:
  Email: admin@erp-lite.test
  Password: password

User Account:
  Email: user@erp-lite.test
  Password: password
```

## API Documentation

### Authentication

**Login**
```bash
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@erp-lite.test",
  "password": "password"
}

Response:
{
  "success": true,
  "data": {
    "user": { ... },
    "token": "1|xyz...",
    "permissions": [...]
  }
}
```

**Get Current User**
```bash
GET /api/auth/me
Authorization: Bearer {token}
```

### Resources

All resource endpoints require `Authorization: Bearer {token}` header.

**Available Resources:**
- `/api/warehouses` - Warehouse management
- `/api/products` - Product catalog with inventory
- `/api/customers` - Customer management
- `/api/quotations` - Quotation generation
- `/api/invoices` - Invoice creation (validates stock, deducts inventory)
- `/api/payments` - Payment recording (updates invoice balance)

See [PHASE1_SUCCESS.md](PHASE1_SUCCESS.md) for complete API reference.

## Business Rules

1. **Invoice Deletion:** Blocked if invoice has payments
2. **Stock Validation:** Prevents invoice creation if insufficient stock
3. **Partial Payments:** Allowed, validates `amount <= invoice.balance`
4. **Invoice Status:** Auto-calculated from balance (unpaid/partial/paid)
5. **Credit Limit:** Optional validation on invoice creation
6. **Inventory Impact:**
   - Quotations: No inventory change
   - Invoices: Reduces inventory on creation
   - Payments: No inventory change

## Architecture

**Repository-Service Pattern:**
```
Controller (thin, 5-10 lines)
  ↓
FormRequest (validation)
  ↓
Service (business logic in DB transactions)
  ↓
Repository (data access, query building)
  ↓
Model (Eloquent relationships)
  ↓
Database
```

**Key Components:**
- **Controllers:** Thin, delegate to services
- **Services:** Business logic with transaction safety
- **Repositories:** Query building and data access
- **Models:** Relationships and accessors only
- **Observers:** Automatic audit logging
- **Policies:** Authorization rules
- **FormRequests:** Input validation
- **Resources:** Response transformation

## Development

### Available Commands

```bash
# Setup from scratch
composer setup

# Development (concurrent: Laravel + Queue + Logs + Vite)
composer dev

# Code formatting (Laravel Pint)
composer pint

# Run tests
composer test

# Database
php artisan migrate:fresh --seed
php artisan migrate:status

# Clear caches
php artisan optimize:clear
```

### Testing

```bash
# Run automated API tests
.\test-api.ps1

# PHPUnit tests (when created)
php artisan test
```

### Code Style

- **PHP:** Laravel Pint (PSR-12 based)
- **Eloquent:** Use `query()` for clarity
- **Routes:** Prefix all API routes with `/api/`
- **Naming:** 
  - `snake_case` for database columns
  - `camelCase` for JavaScript/Vue
  - `PascalCase` for classes

## Project Structure

```
app/
├── Enums/              # Type-safe enums (UserRole, InvoiceStatus, etc.)
├── Exceptions/         # Custom exceptions
├── Helpers/            # ApiResponse helper
├── Http/
│   ├── Controllers/    # API controllers (thin)
│   ├── Middleware/     # EnsureJsonResponse
│   ├── Requests/       # FormRequest validation
│   └── Resources/      # API response transformers
├── Models/             # Eloquent models
├── Observers/          # Audit logging observers
├── Policies/           # Authorization policies
├── Repositories/       # Data access layer
└── Services/           # Business logic layer

database/
├── migrations/         # 14 table migrations
└── seeders/           # Test data seeders

routes/
└── api.php            # 32 API endpoints
```

## Documentation

- **[PRD.md](PRD.md)** - Complete product requirements
- **[PHASE1_COMPLETED.md](PHASE1_COMPLETED.md)** - Detailed component documentation
- **[PHASE1_SUCCESS.md](PHASE1_SUCCESS.md)** - Quick start guide
- **[.github/copilot-instructions.md](.github/copilot-instructions.md)** - AI coding guidelines

## License

The ERP-lite system is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Built with ❤️ using Laravel 12**


In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
