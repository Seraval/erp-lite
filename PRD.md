# Product Requirements Document
## Supplier ERP-lite System

**Version:** 1.0  
**Last Updated:** January 15, 2026  
**Stack:** Laravel 11+, MySQL 8+, Livewire/Inertia (optional)

---

## 1. Project Overview

A multi-warehouse supplier management system for tracking inventory, customer quotations, invoices, payments, and collections with comprehensive audit trails.

### Core Objectives
- Manage inventory across multiple warehouses
- Track supplier deliveries and stock movements
- Generate customer quotations and invoices
- Record payments and collections
- Provide real-time reporting and analytics
- Maintain complete audit trail for compliance

---

## 2. System Architecture

### 2.1 Architecture Overview

The ERP-lite system follows a **modern decoupled architecture** with a Laravel REST API backend and Vue.js SPA frontend, enabling scalability, maintainability, and clear separation of concerns.

```
┌─────────────────────────────────────────────────────────────────┐
│                         Client Layer                            │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │           Vue.js 3 Single Page Application               │  │
│  │  - Composition API  - Pinia Store  - Vue Router          │  │
│  │  - Tailwind CSS    - Material Design  - Axios HTTP       │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕ HTTP/JSON
┌─────────────────────────────────────────────────────────────────┐
│                      API Gateway Layer                          │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Laravel Sanctum Authentication & Authorization          │  │
│  │  - Token-based Auth  - CORS  - Rate Limiting             │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                     Application Layer                           │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │               Laravel 11+ Backend API                    │  │
│  │                                                          │  │
│  │  Controllers → Form Requests → Services → Repositories  │  │
│  │       ↓              ↓             ↓           ↓        │  │
│  │  Routing      Validation    Business    Data Access     │  │
│  │                             Logic       Layer           │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                      Domain Layer                               │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  Models  - Observers  - Events  - Policies - Gates      │  │
│  │  - Eloquent ORM  - Relationships  - Accessors/Mutators  │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
                              ↕
┌─────────────────────────────────────────────────────────────────┐
│                    Data Persistence Layer                       │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │              MySQL 8+ Database                           │  │
│  │  - Transactions  - Indexes  - Foreign Keys               │  │
│  └──────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

---

### 2.2 Backend Architecture (Laravel 11+)

#### 2.2.1 Directory Structure

```
app/
├── Http/
│   ├── Controllers/           # API Controllers (thin, delegate to services)
│   │   ├── Api/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   ├── LogoutController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── WarehouseController.php
│   │   │   ├── ProductController.php
│   │   │   ├── InventoryController.php
│   │   │   ├── SupplierController.php
│   │   │   ├── DeliveryController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── QuotationController.php
│   │   │   ├── InvoiceController.php
│   │   │   ├── PaymentController.php
│   │   │   ├── ReportController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       ├── CheckUserRole.php
│   │       ├── LogApiRequests.php
│   │       └── EnsureJsonResponse.php
│   │
│   ├── Requests/              # Form Request Validation
│   │   ├── Auth/
│   │   │   ├── LoginRequest.php
│   │   │   └── RegisterRequest.php
│   │   ├── StoreWarehouseRequest.php
│   │   ├── UpdateWarehouseRequest.php
│   │   ├── StoreProductRequest.php
│   │   ├── StoreInvoiceRequest.php
│   │   ├── UpdateInvoiceRequest.php
│   │   ├── StorePaymentRequest.php
│   │   └── ...
│   │
│   ├── Resources/             # API Response Transformers
│   │   ├── WarehouseResource.php
│   │   ├── ProductResource.php
│   │   ├── InvoiceResource.php
│   │   ├── InvoiceCollection.php
│   │   ├── PaymentResource.php
│   │   └── ...
│   │
│   └── Responses/             # Standardized API Responses
│       └── ApiResponse.php
│
├── Services/                  # Business Logic Layer
│   ├── WarehouseService.php
│   ├── ProductService.php
│   ├── InventoryService.php
│   ├── QuotationService.php
│   ├── InvoiceService.php
│   ├── PaymentService.php
│   ├── ReportService.php
│   └── AuditService.php
│
├── Repositories/              # Data Access Layer
│   ├── WarehouseRepository.php
│   ├── ProductRepository.php
│   ├── InventoryRepository.php
│   ├── InvoiceRepository.php
│   ├── PaymentRepository.php
│   └── ...
│
├── Models/                    # Eloquent Models
│   ├── User.php
│   ├── Warehouse.php
│   ├── Product.php
│   ├── Inventory.php
│   ├── Supplier.php
│   ├── SupplierDelivery.php
│   ├── SupplierDeliveryItem.php
│   ├── Customer.php
│   ├── Quotation.php
│   ├── QuotationItem.php
│   ├── Invoice.php
│   ├── InvoiceItem.php
│   ├── Payment.php
│   └── AuditTrail.php
│
├── Observers/                 # Eloquent Observers for Audit Trail
│   ├── InvoiceObserver.php
│   ├── PaymentObserver.php
│   └── InventoryObserver.php
│
├── Policies/                  # Authorization Policies
│   ├── WarehousePolicy.php
│   ├── InvoicePolicy.php
│   ├── PaymentPolicy.php
│   └── ...
│
├── Exceptions/                # Custom Exceptions
│   ├── InsufficientStockException.php
│   ├── CannotDeleteInvoiceException.php
│   ├── InvalidPaymentAmountException.php
│   └── CreditLimitExceededException.php
│
├── Enums/                     # Enums for type-safe constants
│   ├── InvoiceStatus.php
│   ├── QuotationStatus.php
│   ├── PaymentMethod.php
│   └── DeliveryStatus.php
│
└── Traits/                    # Reusable Traits
    ├── HasAuditTrail.php
    └── ApiResponsable.php
```

#### 2.2.2 Request Flow

```
Client Request
    ↓
Routes (routes/api.php)
    ↓
Middleware (Auth, CORS, Rate Limit)
    ↓
Controller (thin layer)
    ↓
Form Request (validation)
    ↓
Service Layer (business logic)
    ↓
Repository (data access)
    ↓
Model (Eloquent ORM)
    ↓
Database
    ↓
Resource Transformer
    ↓
JSON Response
```

#### 2.2.3 Key Backend Patterns

**Repository Pattern:**
```php
// ProductRepository.php
class ProductRepository {
    public function findWithInventory($id) {
        return Product::with('inventory')->findOrFail($id);
    }
    
    public function getPaginatedProducts($filters, $perPage = 25) {
        return Product::filter($filters)
            ->with('inventory')
            ->paginate($perPage);
    }
}
```

**Service Layer:**
```php
// InvoiceService.php
class InvoiceService {
    public function __construct(
        private InvoiceRepository $invoiceRepo,
        private InventoryService $inventoryService,
        private AuditService $auditService
    ) {}
    
    public function createInvoice(array $data): Invoice {
        DB::beginTransaction();
        try {
            // Validate stock availability
            $this->inventoryService->validateStock($data['items']);
            
            // Create invoice
            $invoice = $this->invoiceRepo->create($data);
            
            // Deduct inventory
            $this->inventoryService->deductStock($invoice);
            
            // Log audit
            $this->auditService->log($invoice, 'created');
            
            DB::commit();
            return $invoice;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
```

**API Response Standardization:**
```php
// ApiResponse.php
class ApiResponse {
    public static function success($data, $message = null, $meta = []) {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'meta' => $meta
        ]);
    }
    
    public static function error($message, $errors = [], $code = 400) {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $code);
    }
}
```

---

### 2.3 Frontend Architecture (Vue.js 3)

#### 2.3.1 Directory Structure

```
resources/
├── js/
│   ├── app.js                 # Entry point
│   │
│   ├── router/                # Vue Router
│   │   ├── index.js
│   │   ├── guards.js          # Navigation guards
│   │   └── routes/
│   │       ├── auth.js
│   │       ├── dashboard.js
│   │       ├── warehouses.js
│   │       ├── products.js
│   │       ├── invoices.js
│   │       └── reports.js
│   │
│   ├── stores/                # Pinia State Management
│   │   ├── index.js
│   │   ├── auth.js            # Auth state (user, token)
│   │   ├── warehouses.js
│   │   ├── products.js
│   │   ├── invoices.js
│   │   ├── payments.js
│   │   └── ui.js              # UI state (loading, modals, toasts)
│   │
│   ├── composables/           # Reusable Composition Functions
│   │   ├── useApi.js          # HTTP wrapper with auth
│   │   ├── useForm.js         # Form handling
│   │   ├── usePagination.js
│   │   ├── useFilter.js
│   │   ├── useToast.js
│   │   ├── useModal.js
│   │   └── usePermissions.js
│   │
│   ├── services/              # API Service Layer
│   │   ├── api.js             # Axios instance
│   │   ├── auth.service.js
│   │   ├── warehouse.service.js
│   │   ├── product.service.js
│   │   ├── invoice.service.js
│   │   ├── payment.service.js
│   │   └── report.service.js
│   │
│   ├── components/            # Vue Components
│   │   ├── layout/
│   │   │   ├── AppLayout.vue
│   │   │   ├── Sidebar.vue
│   │   │   ├── Navbar.vue
│   │   │   └── Footer.vue
│   │   │
│   │   ├── ui/                # Reusable UI Components
│   │   │   ├── Button.vue
│   │   │   ├── Card.vue
│   │   │   ├── Input.vue
│   │   │   ├── Select.vue
│   │   │   ├── Table.vue
│   │   │   ├── Pagination.vue
│   │   │   ├── Modal.vue
│   │   │   ├── Toast.vue
│   │   │   ├── Dropdown.vue
│   │   │   ├── Badge.vue
│   │   │   ├── Spinner.vue
│   │   │   └── DatePicker.vue
│   │   │
│   │   ├── warehouses/
│   │   │   ├── WarehouseList.vue
│   │   │   ├── WarehouseForm.vue
│   │   │   └── WarehouseCard.vue
│   │   │
│   │   ├── products/
│   │   │   ├── ProductList.vue
│   │   │   ├── ProductForm.vue
│   │   │   ├── ProductCard.vue
│   │   │   └── InventoryBadge.vue
│   │   │
│   │   ├── invoices/
│   │   │   ├── InvoiceList.vue
│   │   │   ├── InvoiceForm.vue
│   │   │   ├── InvoiceDetail.vue
│   │   │   ├── InvoiceItemsTable.vue
│   │   │   └── InvoiceStatusBadge.vue
│   │   │
│   │   ├── payments/
│   │   │   ├── PaymentList.vue
│   │   │   ├── PaymentForm.vue
│   │   │   └── PaymentCard.vue
│   │   │
│   │   └── reports/
│   │       ├── CustomerStatement.vue
│   │       ├── AgingReport.vue
│   │       ├── CollectionReport.vue
│   │       └── SalesChart.vue
│   │
│   ├── views/                 # Page Components
│   │   ├── Auth/
│   │   │   ├── Login.vue
│   │   │   └── Register.vue
│   │   ├── Dashboard.vue
│   │   ├── warehouses/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   └── Edit.vue
│   │   ├── invoices/
│   │   │   ├── Index.vue
│   │   │   ├── Create.vue
│   │   │   ├── Edit.vue
│   │   │   └── Show.vue
│   │   └── reports/
│   │       └── Index.vue
│   │
│   ├── utils/                 # Utility Functions
│   │   ├── formatters.js      # Date, currency formatters
│   │   ├── validators.js      # Custom validators
│   │   ├── helpers.js
│   │   └── constants.js
│   │
│   └── styles/
│       └── main.css           # Tailwind imports
│
├── css/
│   └── app.css
│
└── views/
    └── app.blade.php          # SPA entry HTML
```

#### 2.3.2 State Management (Pinia)

```javascript
// stores/invoices.js
import { defineStore } from 'pinia'
import InvoiceService from '@/services/invoice.service'

export const useInvoiceStore = defineStore('invoices', {
  state: () => ({
    invoices: [],
    currentInvoice: null,
    loading: false,
    pagination: {
      currentPage: 1,
      perPage: 25,
      total: 0
    }
  }),
  
  actions: {
    async fetchInvoices(filters = {}) {
      this.loading = true
      try {
        const response = await InvoiceService.getAll(filters)
        this.invoices = response.data
        this.pagination = response.meta
      } finally {
        this.loading = false
      }
    },
    
    async createInvoice(data) {
      const response = await InvoiceService.create(data)
      this.invoices.unshift(response.data)
      return response.data
    },
    
    async deleteInvoice(id) {
      await InvoiceService.delete(id)
      this.invoices = this.invoices.filter(inv => inv.id !== id)
    }
  },
  
  getters: {
    unpaidInvoices: (state) => state.invoices.filter(inv => inv.balance > 0),
    totalOutstanding: (state) => state.invoices.reduce((sum, inv) => sum + inv.balance, 0)
  }
})
```

#### 2.3.3 Composables Pattern

```javascript
// composables/useApi.js
import { ref } from 'vue'
import axios from '@/services/api'

export function useApi(apiFunction) {
  const data = ref(null)
  const error = ref(null)
  const loading = ref(false)
  
  const execute = async (...args) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await apiFunction(...args)
      data.value = response.data
      return response
    } catch (e) {
      error.value = e.response?.data?.message || 'An error occurred'
      throw e
    } finally {
      loading.value = false
    }
  }
  
  return { data, error, loading, execute }
}
```

#### 2.3.4 Component Communication Flow

```
User Interaction (Click, Submit)
    ↓
Component Event Handler
    ↓
Call Store Action (Pinia)
    ↓
Service Layer (API call)
    ↓
Axios HTTP Request
    ↓
Backend API
    ↓
Update Store State
    ↓
Reactive UI Update
```

---

### 2.4 Data Flow Architecture

#### 2.4.1 Invoice Creation Flow

```
┌─────────────────────────────────────────────────────────────┐
│  1. User fills invoice form (InvoiceForm.vue)              │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  2. Submit → Store Action (useInvoiceStore.createInvoice)  │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  3. API Call (InvoiceService.create)                       │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  4. Backend: InvoiceController → StoreInvoiceRequest       │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  5. InvoiceService.createInvoice()                         │
│     - Validate stock (InventoryService)                    │
│     - Create invoice (InvoiceRepository)                   │
│     - Create invoice items                                 │
│     - Deduct inventory (DB Transaction)                    │
│     - Log audit trail (InvoiceObserver)                    │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  6. Return InvoiceResource (formatted response)            │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  7. Frontend updates state & navigates to invoice detail   │
└─────────────────────────────────────────────────────────────┘
```

#### 2.4.2 Authentication Flow

```
┌─────────────────────────────────────────────────────────────┐
│  1. User submits login form (Login.vue)                    │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  2. AuthService.login(credentials)                         │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  3. POST /api/auth/login (Laravel Sanctum)                 │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  4. Backend validates & returns token + user data          │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  5. Store token in localStorage                            │
│  6. Update auth store (useAuthStore)                       │
│  7. Set axios default header: Authorization: Bearer token  │
└─────────────────────────────────────────────────────────────┘
                         ↓
┌─────────────────────────────────────────────────────────────┐
│  8. Router navigates to dashboard                          │
└─────────────────────────────────────────────────────────────┘
```

---

### 2.5 Security Architecture

#### 2.5.1 Authentication & Authorization Layers

```
Frontend:
- Token stored in localStorage
- Axios interceptor adds Bearer token to all requests
- Route guards check auth state before navigation
- Permissions checked via composable (usePermissions)

Backend:
- Laravel Sanctum middleware validates token
- Gates/Policies enforce role-based permissions
- Rate limiting on auth endpoints (5 attempts/minute)
- CORS configured for SPA domain only
```

#### 2.5.2 Data Validation Layers

```
Layer 1: Frontend (Vue Components)
- Input type validation (email, number, date)
- Required field checks
- Custom validators (VeeValidate/Vuelidate)
- Immediate user feedback

Layer 2: API Request (Axios)
- Data sanitization before sending
- Request payload structure validation

Layer 3: Backend Form Requests
- Comprehensive validation rules
- Authorization checks (user can perform action)
- Custom validation logic

Layer 4: Service Layer
- Business rule validation (stock availability, credit limits)
- Complex validation logic
- Throw custom exceptions

Layer 5: Database
- Schema constraints (NOT NULL, UNIQUE, FOREIGN KEY)
- Data integrity enforcement
```

---

### 2.6 Database Architecture

#### 2.6.1 Schema Optimization Strategy

**Indexing Strategy:**
```sql
-- Primary indexes
CREATE INDEX idx_invoices_customer_id ON invoices(customer_id);
CREATE INDEX idx_invoices_date ON invoices(invoice_date);
CREATE INDEX idx_invoices_status ON invoices(status);
CREATE INDEX idx_payments_invoice_id ON payments(invoice_id);
CREATE INDEX idx_payments_date ON payments(payment_date);

-- Composite indexes for common queries
CREATE INDEX idx_invoices_customer_date ON invoices(customer_id, invoice_date);
CREATE INDEX idx_inventory_product_warehouse ON inventory(product_id, warehouse_id);
```

**Relationship Diagram:**
```
users ──┐
        │
warehouses ──┬── inventory ──── products
             │
             ├── supplier_deliveries ── suppliers
             │         │
             │         └── supplier_delivery_items ── products
             │
invoices ────┼── customers
    │        │
    ├── invoice_items ── products
    │
    └── payments

quotations ── customers
    │
    └── quotation_items ── products

audit_trails ─┬── users
              └── (polymorphic: invoices, payments, etc.)
```

---

### 2.7 Deployment Architecture

```
┌──────────────────────────────────────────────────────────┐
│                      Production                          │
│                                                          │
│  ┌────────────────┐         ┌──────────────────┐       │
│  │   Web Server   │         │   Application    │       │
│  │   (Nginx)      │ ──────→ │   (PHP-FPM)     │       │
│  │   - SSL/TLS    │         │   - Laravel      │       │
│  │   - Static     │         │   - Queue Worker │       │
│  │     assets     │         └──────────────────┘       │
│  └────────────────┘                  ↓                  │
│                                      ↓                  │
│                          ┌──────────────────┐          │
│                          │   MySQL 8+      │          │
│                          │   - Replication │          │
│                          │   - Daily Backup│          │
│                          └──────────────────┘          │
│                                                          │
│  ┌────────────────┐         ┌──────────────────┐       │
│  │   Redis        │         │   File Storage   │       │
│  │   - Cache      │         │   - Uploads      │       │
│  │   - Sessions   │         │   - PDFs         │       │
│  │   - Queue      │         └──────────────────┘       │
│  └────────────────┘                                     │
└──────────────────────────────────────────────────────────┘
```

---

### 2.8 Technology Stack Summary

| Layer | Technology | Purpose |
|-------|-----------|---------|
| **Frontend** | Vue.js 3 (Composition API) | SPA framework |
| | Pinia | State management |
| | Vue Router | Client-side routing |
| | Axios | HTTP client |
| | Tailwind CSS | Utility-first styling |
| | Vite | Build tool |
| **Backend** | Laravel 11+ | RESTful API |
| | Laravel Sanctum | SPA authentication |
| | Eloquent ORM | Database abstraction |
| | Spatie Activity Log | Audit trail |
| **Database** | MySQL 8+ | Primary database |
| | Redis | Cache & sessions |
| **Development** | Composer | PHP dependency management |
| | NPM | JS dependency management |
| | PHPUnit | Backend testing |
| | Vitest | Frontend testing |
| **DevOps** | Git | Version control |
| | GitHub Actions | CI/CD pipeline |
| | Docker (optional) | Containerization |

---

## 3. User Roles & Authentication

### Role Definitions

| Role | Permissions |
|------|-------------|
| **Admin** | Full system access: user management, settings, all CRUD operations, audit logs |
| **User** | Limited access: view-only dashboard, create quotations, record payments (configurable) |

### Authentication Requirements
- Laravel Breeze/Fortify/Jetstream
- Email/password login
- Password reset functionality
- Session management
- Role-based access control (Gates/Policies)
- Optional: 2FA for admins

---

## 3. Core Modules

### 3.1 Warehouse Management
**Purpose:** Track multiple warehouse locations and inventory distribution

**CRUD Operations:**
- Create/update/delete warehouses
- Assign inventory to warehouses
- Transfer inventory between warehouses

**Fields:**
- `id`, `name`, `code`, `address`, `contact_person`, `phone`, `is_active`, `created_at`, `updated_at`

---

### 3.2 Product/Inventory Management
**Purpose:** Maintain product catalog with warehouse-specific stock levels

**CRUD Operations:**
- Create/update/delete products
- View stock levels per warehouse
- Stock adjustment (with reason tracking)

**Fields:**
- `id`, `sku`, `part_number`, `brand`, `name`, `description`, `unit_price`, `unit_of_measure`, `category`, `is_active`
- **Inventory:** `product_id`, `warehouse_id`, `quantity_on_hand`, `last_updated`

---

### 3.3 Supplier Deliveries
**Purpose:** Record incoming stock from suppliers

**CRUD Operations:**
- Create delivery record
- Update delivery (before confirmation)
- Delete unconfirmed deliveries
- Confirm delivery (affects inventory)

**Fields:**
- `id`, `supplier_id`, `warehouse_id`, `delivery_number`, `delivery_date`, `status` (pending/confirmed), `notes`
- **Line Items:** `delivery_id`, `product_id`, `quantity`, `unit_cost`

**Business Logic:**
- On confirmation: `inventory.quantity_on_hand += delivered_quantity`
- Audit trail entry created

---

### 3.4 Customer Quotations
**Purpose:** Generate price quotes for customers (non-binding)

**CRUD Operations:**
- Create/update/delete quotations
- Convert quotation to invoice
- Mark as approved/rejected/expired

**Fields:**
- `id`, `customer_id`, `quotation_number`, `quotation_date`, `expiry_date`, `status` (draft/sent/approved/rejected/expired), `subtotal`, `tax`, `total`, `notes`
- **Line Items:** `quotation_id`, `product_id`, `quantity`, `unit_price`, `discount`, `line_total`

**Business Logic:**
- ⚠️ **Does NOT affect inventory**
- Auto-expire after expiry_date
- Can be converted to invoice

---

### 3.5 Invoices
**Purpose:** Finalize sales and reduce inventory

**CRUD Operations:**
- Create invoice (from quotation or standalone)
- Update invoice (only if no payments exist)
- **Delete: FORBIDDEN if any payment exists**

**Fields:**
- `id`, `customer_id`, `quotation_id` (nullable), `invoice_number`, `invoice_date`, `due_date`, `warehouse_id`, `subtotal`, `tax`, `total`, `paid_amount`, `balance`, `status` (unpaid/partial/paid), `notes`
- **Line Items:** `invoice_id`, `product_id`, `quantity`, `unit_price`, `discount`, `line_total`

**Business Logic:**
- ✅ **Reduces inventory on creation:** `inventory.quantity_on_hand -= sold_quantity`
- Auto-calculate: `balance = total - paid_amount`
- Status update based on balance:
  - `balance = 0` → paid
  - `0 < balance < total` → partial
  - `balance = total` → unpaid
- **Deletion blocked if payments.count > 0**

---

### 3.6 Payments & Collections
**Purpose:** Record customer payments against invoices

**CRUD Operations:**
- Create payment
- Update payment (admin only)
- Delete payment (admin only, reverses invoice balance)

**Fields:**
- `id`, `invoice_id`, `customer_id`, `payment_date`, `amount`, `payment_method` (cash/check/bank_transfer), `reference_number`, `notes`, `created_by`

**Business Logic:**
- ⚠️ **Does NOT affect inventory**
- On create: `invoice.paid_amount += payment.amount`
- On delete: `invoice.paid_amount -= payment.amount`
- Validate: `payment.amount <= invoice.balance`
- Partial payments allowed

---

### 3.7 Monthly Collections (Calculated)
**Purpose:** Aggregate customer payments per month

**Implementation:**
- **NOT stored in database**
- Generated via query:
```sql
SELECT customer_id, YEAR(payment_date) as year, MONTH(payment_date) as month, 
       SUM(amount) as total_collected
FROM payments
GROUP BY customer_id, year, month
```

**Extended Requirement:** For each customer, the monthly collection view must include a detailed list of all quotations and invoices created within the specific month. Each item must show:
- Type: `quotation` or `invoice`
- Reference number (quotation_number / invoice_number)
- Date
- Total value for that item

The view should also show the aggregated totals for the month:
- `total_invoiced_and_quoted` = sum of invoice + quotation totals for the month
- `total_collected` = sum of payments received during the month

**Sample SQL (items list for a customer & month):**
```sql
SELECT 'invoice' AS type, invoice_number AS reference, invoice_date AS date, total
FROM invoices
WHERE customer_id = :customer_id
  AND YEAR(invoice_date) = :year
  AND MONTH(invoice_date) = :month
UNION ALL
SELECT 'quotation' AS type, quotation_number AS reference, quotation_date AS date, total
FROM quotations
WHERE customer_id = :customer_id
  AND YEAR(quotation_date) = :year
  AND MONTH(quotation_date) = :month
ORDER BY date;
```

**Sample SQL (monthly totals per customer):**
```sql
-- Total invoiced + quoted for the month
SELECT customer_id, SUM(total) AS total_invoiced_and_quoted
FROM (
  SELECT customer_id, total, invoice_date AS dt FROM invoices
  WHERE YEAR(invoice_date) = :year AND MONTH(invoice_date) = :month
  UNION ALL
  SELECT customer_id, total, quotation_date AS dt FROM quotations
  WHERE YEAR(quotation_date) = :year AND MONTH(quotation_date) = :month
) x
GROUP BY customer_id;

-- Total collected (payments) for the month
SELECT customer_id, SUM(amount) AS total_collected
FROM payments
WHERE YEAR(payment_date) = :year AND MONTH(payment_date) = :month
GROUP BY customer_id;
```

---

### 3.8 Audit Trail
**Purpose:** Track all critical data changes

**Fields:**
- `id`, `user_id`, `auditable_type`, `auditable_id`, `action` (created/updated/deleted), `old_values` (JSON), `new_values` (JSON), `ip_address`, `user_agent`, `created_at`

**Tracked Models:**
- Invoices, Payments, Inventory Adjustments, Supplier Deliveries

**Implementation:**
- Use Laravel Observer pattern or `spatie/laravel-activitylog`

---

## 4. Database Schema (High-Level)

```
users
├─ id, name, email, password, role, is_active

warehouses
├─ id, name, code, address, contact_person, phone

products
├─ id, sku, part_number, brand, name, description, unit_price, unit_of_measure

inventory
├─ id, product_id, warehouse_id, quantity_on_hand
├─ UNIQUE(product_id, warehouse_id)

suppliers
├─ id, name, contact_person, email, phone, address

supplier_deliveries
├─ id, supplier_id, warehouse_id, delivery_number, delivery_date, status

supplier_delivery_items
├─ id, delivery_id, product_id, quantity, unit_cost

customers
├─ id, name, contact_person, email, phone, address, credit_limit

quotations
├─ id, customer_id, quotation_number, quotation_date, expiry_date, status, total

quotation_items
├─ id, quotation_id, product_id, quantity, unit_price, discount, line_total

invoices
├─ id, customer_id, quotation_id, invoice_number, invoice_date, due_date, 
├─ warehouse_id, subtotal, tax, total, paid_amount, balance, status

invoice_items
├─ id, invoice_id, product_id, quantity, unit_price, discount, line_total

payments
├─ id, invoice_id, customer_id, payment_date, amount, payment_method, 
├─ reference_number, created_by

audit_trails
├─ id, user_id, auditable_type, auditable_id, action, old_values, new_values,
├─ ip_address, created_at
```

**Relationships:**
- Invoice → Customer (belongsTo)
- Invoice → Invoice Items (hasMany)
- Invoice → Payments (hasMany)
- Payment → Invoice (belongsTo)
- Inventory → Product + Warehouse (composite key)
- Supplier Delivery → Warehouse (belongsTo)

---

## 5. Business Rules (Critical)

| Rule | Description |
|------|-------------|
| **Invoice Deletion** | ❌ Cannot delete if `payments.count > 0` |
| **Partial Payments** | ✅ Allowed: `payment.amount <= invoice.balance` |
| **Quotation Inventory** | ⚠️ Does **NOT** affect inventory |
| **Invoice Inventory** | ✅ **DOES** reduce inventory on creation |
| **Payment Inventory** | ⚠️ Does **NOT** affect inventory |
| **Monthly Collections** | 📊 Calculated dynamically, not stored |
| **Stock Validation** | ❌ Prevent invoice if `quantity > available_stock` |
| **Audit Trail** | ✅ Log all invoice/payment/inventory changes |
| **Negative Stock** | ❌ Prevent negative inventory (configurable) |

---

## 6. Reports & Analytics

### 6.1 Customer Statement of Account
**Purpose:** Show all transactions for a customer

**Includes:**
- Opening balance
- All invoices (date, number, amount)
- All payments (date, reference, amount)
- Running balance
- Closing balance

**Filters:** Date range, customer

---

### 6.2 Monthly Collection Report
**Purpose:** Track payment collections per month

**Query:**
```php
Payment::selectRaw('YEAR(payment_date) as year, MONTH(payment_date) as month, 
                    SUM(amount) as total')
       ->groupBy('year', 'month')
       ->get();
```

**Filters:** Date range, customer, payment method

**Extended Requirement:** Report must be able to return, per customer for a specific month, the list of all quotations and invoices (reference number and total value) and the aggregated totals for that month (total_invoiced_and_quoted and total_collected).

**Eloquent Example (items + totals):**
```php
// Items (invoices + quotations) for customer in month
$items = DB::table('invoices')
    ->select(DB::raw("'invoice' as type"), 'invoice_number as reference', 'invoice_date as date', 'total')
    ->where('customer_id', $customerId)
    ->whereYear('invoice_date', $year)
    ->whereMonth('invoice_date', $month)
    ->unionAll(
        DB::table('quotations')
            ->select(DB::raw("'quotation' as type"), 'quotation_number as reference', 'quotation_date as date', 'total')
            ->where('customer_id', $customerId)
            ->whereYear('quotation_date', $year)
            ->whereMonth('quotation_date', $month)
    )
    ->orderBy('date')
    ->get();

// Totals
$totals = [
    'total_invoiced_and_quoted' => DB::table(DB::raw("(
        SELECT customer_id, total FROM invoices WHERE YEAR(invoice_date) = $year AND MONTH(invoice_date) = $month
        UNION ALL
        SELECT customer_id, total FROM quotations WHERE YEAR(quotation_date) = $year AND MONTH(quotation_date) = $month
    ) as x"))->where('customer_id', $customerId)->sum('total'),
    'total_collected' => Payment::where('customer_id', $customerId)
                            ->whereYear('payment_date', $year)
                            ->whereMonth('payment_date', $month)
                            ->sum('amount')
];
```

**Sample Response:**
```json
{
  "customer_id": 123,
  "year": 2026,
  "month": 1,
  "items": [
    {"type":"invoice","reference":"INV-001","date":"2026-01-05","total":1200.00},
    {"type":"quotation","reference":"QUO-010","date":"2026-01-12","total":300.00}
  ],
  "total_invoiced_and_quoted": 1500.00,
  "total_collected": 1000.00
}
```

---

### 6.3 Outstanding Receivables
**Purpose:** List all unpaid/partial invoices

**Query:**
```php
Invoice::where('balance', '>', 0)
       ->with('customer')
       ->orderBy('due_date')
       ->get();
```

**Columns:** Customer, Invoice #, Date, Due Date, Total, Paid, Balance

---

### 6.4 Sales Per Product
**Purpose:** Analyze best-selling products

**Query:**
```php
InvoiceItem::selectRaw('product_id, SUM(quantity) as total_qty, 
                        SUM(line_total) as total_sales')
           ->groupBy('product_id')
           ->with('product')
           ->get();
```

**Filters:** Date range, product, warehouse

---

### 6.5 Sales Per Customer
**Purpose:** Identify top customers

**Query:**
```php
Invoice::selectRaw('customer_id, COUNT(*) as invoice_count, 
                    SUM(total) as total_sales')
        ->groupBy('customer_id')
        ->with('customer')
        ->get();
```

**Filters:** Date range, customer

---

### 6.6 Aging Report (30/60/90 Days)
**Purpose:** Track overdue invoices

**Logic:**
```php
$today = now();
$aging = Invoice::where('balance', '>', 0)
    ->selectRaw("customer_id,
                 SUM(CASE WHEN DATEDIFF('{$today}', due_date) <= 30 THEN balance ELSE 0 END) as current,
                 SUM(CASE WHEN DATEDIFF('{$today}', due_date) BETWEEN 31 AND 60 THEN balance ELSE 0 END) as days_30,
                 SUM(CASE WHEN DATEDIFF('{$today}', due_date) BETWEEN 61 AND 90 THEN balance ELSE 0 END) as days_60,
                 SUM(CASE WHEN DATEDIFF('{$today}', due_date) > 90 THEN balance ELSE 0 END) as days_90")
    ->groupBy('customer_id')
    ->with('customer')
    ->get();
```

---

## 7. Dashboard Requirements

### Admin Dashboard
- Total revenue (current month)
- Outstanding receivables
- Low stock alerts
- Recent invoices
- Recent payments
- Pending supplier deliveries
- Quick stats: total customers, total products, total invoices

### User Dashboard
- Assigned tasks (if workflow implemented)
- Recent quotations
- Pending approvals (if applicable)
- Quick search: customers, products

---

## 8. Technical Requirements

### Framework & Tools
- **Backend:** Laravel 11+ (RESTful API)
- **Frontend:** Vue.js 3 (Composition API)
- **Database:** MySQL 8+ / PostgreSQL
- **UI Framework:** Tailwind CSS 3+ with Material Design inspired components
- **State Management:** Pinia (Vue 3 state management)
- **HTTP Client:** Axios
- **PDF:** barryvdh/laravel-dompdf
- **Excel:** maatwebsite/laravel-excel
- **Audit:** spatie/laravel-activitylog
- **Authentication:** Laravel Sanctum (SPA authentication)

### UI/UX Design
- **Design System:** Material Design principles (elevation, shadows, ripple effects)
- **Components:** Custom Vue 3 components styled with Tailwind CSS
- **Icons:** Material Design Icons or Heroicons
- **Color Palette:** Modern, minimal, accessible (WCAG AA compliant)
- **Layout:** Clean card-based interface with subtle shadows
- **Responsive:** Mobile-first design approach
- **Animations:** Smooth transitions using Vue Transition components

### Development Standards
- **Architecture:** 
  - Backend: Repository pattern + Service layer
  - Frontend: Composables for reusable logic
- **Validation:** 
  - Backend: Form Requests for all API endpoints
  - Frontend: Vuelidate or VeeValidate
- **Authorization:** Laravel Policies + Vue route guards
- **Testing:** 
  - Backend: PHPUnit feature tests for critical paths
  - Frontend: Vitest + Vue Test Utils
- **API:** RESTful JSON API with standardized responses
- **Queue:** Use queues for PDF generation, email notifications
- **Build Tool:** Vite for fast development and optimized builds

---

## 9. Security Requirements

- ✅ SQL injection protection (Eloquent ORM)
- ✅ CSRF protection (Laravel default)
- ✅ XSS protection (Blade escaping)
- ✅ Rate limiting on login
- ✅ Input sanitization
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control
- ✅ Audit trail for sensitive operations
- ✅ Database backups (daily)

---

## 10. Development Phases

### Phase 1: Foundation (Week 1-2)
- ✅ Laravel 11 API setup with Sanctum authentication
- ✅ Vue 3 + Vite project initialization
- ✅ Tailwind CSS configuration with Material Design theme
- ✅ User roles & permissions (Laravel Gates/Policies)
- ✅ Database migrations
- ✅ Base Vue components (Button, Card, Input, Table)
- ✅ API authentication flow (login/logout/register)
- ✅ Admin & User dashboard layouts

### Phase 2: Core Modules (Week 3-5)
- ✅ Warehouses CRUD
- ✅ Products & Inventory CRUD
- ✅ Suppliers & Deliveries CRUD
- ✅ Customers CRUD

### Phase 3: Sales Flow (Week 6-7)
- ✅ Quotations module
- ✅ Invoices module (with inventory deduction)
- ✅ Payments module
- ✅ Implement business rules

### Phase 4: Reporting (Week 8)
- ✅ Customer statement
- ✅ Monthly collections
- ✅ Outstanding receivables
- ✅ Sales reports
- ✅ Aging report

### Phase 5: Audit & Polish (Week 9-10)
- ✅ Audit trail implementation
- ✅ PDF/Excel export
- ✅ Testing & bug fixes
- ✅ Performance optimization
- ✅ Documentation
Laravel REST API)

### Authentication
```
POST   /api/auth/login          - Login and get token
POST   /api/auth/logout         - Logout and revoke token
POST   /api/auth/register       - Register new user (admin only)
GET    /api/auth/me             - Get authenticated user
```

### Warehouses
```
GET    /api/warehouses          - List all warehouses
POST   /api/warehouses          - Create warehouse
GET    /api/warehouses/{id}     - Get warehouse details
PUT    /api/warehouses/{id}     - Update warehouse
DELETE /api/warehouses/{id}     - Delete warehouse
```

### Products & Inventory
```
GET    /api/products            - List products (paginated)
POST   /api/products            - Create product
GET    /api/products/{id}       - Get product details
PUT    /api/products/{id}       - Update product
DELETE /api/products/{id}       - Delete product
GET    /api/inventory/{warehouse_id} - Get inventory by warehouse
POST   /api/inventory/adjust    - Adjust inventory
```

### Suppliers & Deliveries
```
GET    /api/suppliers           - List suppliers
POST   /api/suppliers           - Create supplier
GET    /api/deliveries          - List deliveries
POST   /api/deliveries          - Create delivery
PUT    /api/deliveries/{id}/confirm - Confirm delivery
```

### Customers
```
GET    /api/customers           - List customers
POST   /api/customers           - Create customer
GET    /api/customers/{id}      - Get customer details
PUT    /api/customers/{id}      - Update customer
DELETE /api/customers/{id}      - Delete customer
```

### Quotations
```
GET    /api/quotations          - List quotations (with filters)
POST   /api/quotations          - Create quotation
GET    /api/quotations/{id}     - Get quotation details
PUT    /api/quotations/{id}     - Update quotation
DELETE /api/quotations/{id}     - Delete quotation
POST   /api/quotations/{id}/convert - Convert to invoice
```

### Invoices
```
GET    /api/invoices            - List invoices (with filters)
POST   /api/invoices            - Create invoice
GET    /api/invoices/{id}       - Get invoice details
PUT    /api/invoices/{id}       - Update invoice (if no payments)
DELETE /api/invoices/{id}       - Delete invoice (if no payments)
```

### Payments
```
GET    /api/payments            - List all payments
POST   /api/payments            - Create payment
GET    /api/payments/{id}       - Get payment details
GET    /api/invoices/{id}/payments - Get payments for invoice
DELETE /api/payments/{id}       - Delete payment (admin only)
```

### Reports
```
GET    /api/reports/customer-statement/{customer_id}?from=&to= - Customer statement
GET    /api/reports/aging?date=           - Aging report
GET    /api/reports/collections?month=&year= - Monthly collections
GET    /api/reports/sales-by-product?from=&to= - Sales per product
GET    /api/reports/sales-by-customer?from=&to= - Sales per customer
GET    /api/reports/outstanding          - Outstanding receivables
```

### Dashboard
```
GET    /api/dashboard/stats     - Dashboard statistics
GET    /api/dashboard/recent-invoices - Recent invoices
GET    /api/dashboard/recent-payments - Recent payments
```

**Response Format:**
```json
{
  "success": true,
  "data": { ... },
  "message": "Operation successful",
  "meta": {
    "current_page": 1,
    "total": 100
  }
}
```

**Error Format:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."]
  }
}
GET    /api/reports/customer-statement/{customer_id}
GET    /api/reports/aging
GET    /api/reports/collections
```

---

## 12. Key Validations

### Invoice Creation
```php
// Validate stock availability
if ($product->inventory->quantity_on_hand < $quantity) {
    throw new InsufficientStockException();
}

// Validate customer credit limit (optional)
if ($customer->outstanding_balance + $invoice_total > $customer->credit_limit) {
    throw new CreditLimitExceededException();
}
```

### Payment Creation
```php
// Validate payment amount
if ($payment->amount > $invoice->balance) {
    throw new InvalidPaymentAmountException();
}

// Validate payment date
if ($payment->payment_date < $invoice->invoice_date) {
    throw new InvalidPaymentDateException();
}
```

### Invoice Deletion
```php
// Block deletion if payments exist
if ($invoice->payments()->count() > 0) {
    throw new CannotDeleteInvoiceException('Invoice has payments');
}

// Restore inventory
foreach ($invoice->items as $item) {
    $item->product->inventory->increment('quantity_on_hand', $item->quantity);
}
```

---

## 13. Performance Considerations

- **Indexing:** Index all foreign keys, `invoice_number`, `customer_id`, `payment_date`, `due_date`
- **Eager Loading:** Use `with()` to prevent N+1 queries
- **Caching:** Cache product list, warehouse list (rarely changes)
- **Pagination:** Paginate all lists (default 25 per page)
- **Database Transactions:** Wrap invoice creation + inventory update in transaction

---

## 14. Future Enhancements (Post-MVP)

- Multi-currency support
- Automated email notifications (invoice due, overdue)
- Recurring invoices
- Purchase orders to suppliers
- Barcode scanning for inventory
- Mobile app (Flutter/React Native)
- Advanced analytics dashboard
- Multi-tenant support

---

## Appendix: Sample Workflows

### Workflow 1: Create Invoice from Quotation
1. Customer requests quotation
2. User creates quotation → Status: Draft
3. User sends quotation → Status: Sent
4. Customer approves → Status: Approved
5. User converts to invoice → Inventory deducted, invoice created
6. Customer makes partial payment → Invoice status: Partial
7. Customer completes payment → Invoice status: Paid

### Workflow 2: Record Supplier Delivery
1. Admin creates supplier delivery → Status: Pending
2. Admin adds line items (products + quantities)
3. Admin confirms delivery → Inventory increased, status: Confirmed
4. Audit trail logs the inventory change

### Workflow 3: Generate Customer Statement
1. Admin selects customer + date range
2. System fetches all invoices + payments
3. Calculates running balance
4. Exports to PDF

---

**Document Prepared For:** Development Team  
**Approval Required From:** Project Manager, Client Stakeholder  
**Next Steps:** Review, feedback, technical design document

---

*This PRD is a living document and will be updated as requirements evolve.*
