# Phase 2 Testing Checklist

## Pre-Test Setup
- [ ] Ensure Laravel server is running: `http://localhost:8000`
- [ ] Ensure Vite dev server is running: `http://localhost:5173`
- [ ] Login with test credentials
- [ ] Database has sample data (warehouses, products)

---

## Suppliers Module (`/suppliers`)

### Create Operations
- [ ] Click "Add Supplier" button
- [ ] Fill required field: Supplier Name
- [ ] Fill optional fields: Contact Person, Email, Phone, Address
- [ ] Select Status (Active/Inactive)
- [ ] Click "Save Supplier"
- [ ] Verify success message
- [ ] Verify new supplier appears in table

### Read Operations
- [ ] Verify supplier list loads on page load
- [ ] Check all columns display correctly (Name, Contact, Email, Phone, Status)
- [ ] Verify status badge color (Green=Active, Gray=Inactive)
- [ ] Verify pagination appears if > 25 suppliers

### Update Operations
- [ ] Click edit icon on any supplier
- [ ] Verify modal opens with pre-filled data
- [ ] Modify supplier name
- [ ] Click "Save Supplier"
- [ ] Verify changes appear in table

### Delete Operations
- [ ] Click delete icon on any supplier
- [ ] Verify confirmation modal appears
- [ ] Click "Delete" button
- [ ] Verify supplier removed from table

### Search & Filter
- [ ] Type in search box
- [ ] Verify results filter in real-time (300ms debounce)
- [ ] Select "Active" from status filter
- [ ] Verify only active suppliers shown
- [ ] Select "Inactive" from status filter
- [ ] Verify only inactive suppliers shown

### Pagination
- [ ] Navigate to page 2 (if available)
- [ ] Verify "Previous" button is enabled
- [ ] Navigate back to page 1
- [ ] Verify "Previous" button is disabled on page 1
- [ ] Verify page count displays correctly

---

## Deliveries Module (`/deliveries`)

### Create Operations
- [ ] Click "New Delivery" button
- [ ] Fill Delivery Number (e.g., DEL-001)
- [ ] Select Delivery Date
- [ ] Select Supplier from dropdown
- [ ] Select Warehouse from dropdown
- [ ] Add optional notes
- [ ] Click "Add Item" button
- [ ] Select Product from dropdown
- [ ] Enter Quantity (positive integer)
- [ ] Enter Unit Cost (decimal)
- [ ] Add 2-3 more line items
- [ ] Remove one line item (trash icon)
- [ ] Click "Save Delivery"
- [ ] Verify delivery appears with "Pending" status
- [ ] Verify item count shows correctly

### Read Operations
- [ ] Verify deliveries list loads on page load
- [ ] Check all columns display (Delivery #, Supplier, Warehouse, Date, Items, Status)
- [ ] Click view icon (eye icon)
- [ ] Verify view modal shows all delivery details
- [ ] Verify items table shows products, quantities, costs
- [ ] Verify total calculations are correct

### Update Operations
- [ ] Find a PENDING delivery
- [ ] Click edit icon
- [ ] Verify modal opens with pre-filled data
- [ ] Verify line items load correctly
- [ ] Modify delivery date
- [ ] Add one more line item
- [ ] Click "Save Delivery"
- [ ] Verify changes appear in table

### Confirm Delivery
- [ ] Find a PENDING delivery
- [ ] Click confirm icon (green check)
- [ ] Verify confirmation modal appears
- [ ] Click "Confirm" button
- [ ] Verify status changes to "Confirmed"
- [ ] Verify status badge turns green
- [ ] Verify edit/delete icons disappear

### Delete Operations
- [ ] Find a PENDING delivery
- [ ] Click delete icon
- [ ] Verify confirmation modal appears
- [ ] Click "Delete" button
- [ ] Verify delivery removed from table
- [ ] Try to delete a CONFIRMED delivery
- [ ] Verify delete icon is NOT visible

### Search & Filter
- [ ] Type in search box (delivery number)
- [ ] Verify results filter in real-time
- [ ] Select supplier from dropdown
- [ ] Verify only that supplier's deliveries shown
- [ ] Select warehouse from dropdown
- [ ] Verify only that warehouse's deliveries shown
- [ ] Select "Pending" from status filter
- [ ] Verify only pending deliveries shown
- [ ] Select "Confirmed" from status filter
- [ ] Verify only confirmed deliveries shown

### Pagination
- [ ] Navigate through pages (if > 25 deliveries)
- [ ] Verify page navigation works correctly

---

## Edge Cases & Validation

### Suppliers
- [ ] Try to create supplier without name (should fail)
- [ ] Create supplier with very long name (test truncation)
- [ ] Create supplier with invalid email (should fail)
- [ ] Search with special characters
- [ ] Test responsiveness on mobile viewport

### Deliveries
- [ ] Try to save delivery without line items (should show alert)
- [ ] Try to save delivery without required fields (should fail)
- [ ] Add 10+ line items (test scrolling)
- [ ] Select same product multiple times (should allow)
- [ ] Enter negative quantity (should block at input level)
- [ ] Enter negative cost (should block at input level)
- [ ] Test form behavior when API is slow (loading states)

---

## UI/UX Checks

### General
- [ ] All modals open/close correctly
- [ ] Click outside modal to close
- [ ] Cancel buttons work
- [ ] Loading spinners appear during API calls
- [ ] Success/error messages display correctly
- [ ] No console errors in browser DevTools
- [ ] All icons render correctly (Font Awesome)
- [ ] Hover states work on buttons and links
- [ ] Active states work on navigation links

### Responsiveness
- [ ] Test on desktop (1920x1080)
- [ ] Test on tablet (768px)
- [ ] Test on mobile (375px)
- [ ] Verify tables scroll horizontally on small screens
- [ ] Verify modals are scrollable on small screens

### Accessibility
- [ ] Tab through forms (keyboard navigation)
- [ ] Verify all inputs have labels
- [ ] Verify required fields marked with *
- [ ] Verify color contrast is readable

---

## Backend Integration

### API Calls
- [ ] Open Browser DevTools → Network tab
- [ ] Perform CRUD operations
- [ ] Verify correct endpoints called:
  - `GET /api/suppliers`
  - `POST /api/suppliers`
  - `PUT /api/suppliers/{id}`
  - `DELETE /api/suppliers/{id}`
  - `GET /api/supplier-deliveries`
  - `POST /api/supplier-deliveries`
  - `POST /api/supplier-deliveries/{id}/confirm`
- [ ] Verify 200/201 status codes on success
- [ ] Verify 422/400 status codes on validation errors
- [ ] Verify authorization header present in requests

### Database
- [ ] Check `suppliers` table after create
- [ ] Check `supplier_deliveries` table after create
- [ ] Check `supplier_delivery_items` table after create
- [ ] Verify confirmed delivery increases `inventory.quantity_on_hand`

---

## Performance

- [ ] Page load time < 2 seconds
- [ ] Search debounce works (no API call until 300ms after typing stops)
- [ ] Pagination loads quickly
- [ ] Modal animations are smooth
- [ ] No memory leaks (check DevTools Performance tab)

---

## Checklist Status

**Date Started:** _____________  
**Tester:** _____________  
**Completion:** _____ / 100 items

---

## Issues Found

| # | Module | Issue Description | Severity | Status |
|---|--------|------------------|----------|--------|
| 1 |        |                  |          |        |
| 2 |        |                  |          |        |
| 3 |        |                  |          |        |

---

## Sign-Off

**Phase 2 Testing Complete:** ☐ YES ☐ NO  
**Ready for Phase 3:** ☐ YES ☐ NO  
**Tester Signature:** _____________  
**Date:** _____________
