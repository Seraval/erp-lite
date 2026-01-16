# Phase 3 Testing Guide

## Quick Test Scenarios

### Test 1: Complete Sales Workflow (Happy Path)
**Objective:** Verify full quotation → invoice → payment flow

1. **Create Quotation**
   - Navigate to `/quotations`
   - Click "New Quotation"
   - Select customer, set dates
   - Add 2-3 products with quantities
   - Save and verify totals calculate correctly
   - Expected: Quotation created, status = Draft

2. **Convert to Invoice**
   - Change quotation status to "Approved"
   - Click "Convert" button
   - Select warehouse
   - Set invoice date and due date
   - Submit conversion
   - Expected: Invoice created, stock deducted, quotation status = Approved

3. **Verify Stock Deduction**
   - Navigate to `/products`
   - Click stock icon for products in invoice
   - Expected: Quantity decreased by invoice amounts

4. **Record Partial Payment**
   - Navigate to `/payments`
   - Click "Record Payment"
   - Select the created invoice
   - Enter amount = 50% of invoice total
   - Select payment method
   - Save payment
   - Expected: Invoice status = Partial

5. **Record Final Payment**
   - Record another payment for remaining balance
   - Expected: Invoice status = Paid, balance = 0

### Test 2: Stock Validation (Error Path)
**Objective:** Verify system prevents overselling

1. **Check Current Stock**
   - Navigate to `/products`
   - Note available stock for a product in a warehouse

2. **Attempt Overselling**
   - Navigate to `/invoices`
   - Click "New Invoice"
   - Select warehouse
   - Add product with quantity > available stock
   - Expected: Red error message, submit button disabled

3. **Adjust to Valid Quantity**
   - Change quantity to available stock or less
   - Expected: Error clears, submit button enabled

### Test 3: Invoice Deletion Protection
**Objective:** Verify invoices with payments cannot be deleted

1. **Create Invoice Without Payment**
   - Create invoice normally
   - Expected: Edit and Delete buttons visible

2. **Add Payment**
   - Record payment against invoice
   - Go back to invoices list
   - Expected: Edit and Delete buttons hidden

3. **Attempt Deletion via API** (optional dev test)
   ```bash
   curl -X DELETE http://localhost:8000/api/invoices/{id} \
     -H "Authorization: Bearer {token}"
   ```
   - Expected: 400 error "Cannot delete invoice that has payments"

### Test 4: Payment Amount Validation
**Objective:** Verify payments cannot exceed invoice balance

1. **Create Invoice**
   - Total = ₱1000

2. **Record Valid Payment**
   - Amount = ₱600
   - Expected: Success, balance = ₱400

3. **Attempt Overpayment**
   - Try to record payment of ₱500 (exceeds ₱400 balance)
   - Expected: Error message "Amount cannot exceed invoice balance"

### Test 5: Stock Restoration on Invoice Deletion
**Objective:** Verify stock returns when invoice deleted

1. **Note Stock Levels**
   - Check product stock before creating invoice

2. **Create Invoice**
   - Invoice deducts stock
   - Verify stock decreased

3. **Delete Invoice** (if no payments)
   - Click delete, confirm
   - Expected: "Stock has been restored" message

4. **Verify Stock Restoration**
   - Check product stock
   - Expected: Stock returned to original level

### Test 6: Quotation Inventory Neutrality
**Objective:** Verify quotations don't affect stock

1. **Note Stock Levels**
   - Check product stock

2. **Create Quotation**
   - Add products with large quantities
   - Save quotation

3. **Verify Stock Unchanged**
   - Check product stock
   - Expected: Stock levels unchanged

4. **Delete Quotation**
   - Expected: Stock still unchanged

## Test Data Checklist

Before testing, ensure you have:
- [ ] At least 3 customers created
- [ ] At least 2 warehouses created
- [ ] At least 5 products created
- [ ] Products have inventory in at least one warehouse
- [ ] Supplier deliveries confirmed to add stock

## Quick Setup Script (if needed)

```bash
# Start dev server
composer dev

# In another terminal, seed test data (if seeders exist)
php artisan db:seed

# Or manually:
# 1. Login at http://localhost:8000
# 2. Create warehouses: Main, Secondary
# 3. Create products: Product A, B, C
# 4. Create supplier delivery, confirm to add stock
# 5. Create customers: Customer 1, 2, 3
```

## Expected Results Summary

| Test | Expected Outcome |
|------|------------------|
| Quotation Creation | ✅ No stock change |
| Invoice Creation | ✅ Stock deducted |
| Payment Creation | ✅ Balance updated, no stock change |
| Invoice Deletion (no payments) | ✅ Stock restored |
| Invoice Deletion (with payments) | ❌ Blocked |
| Overselling Attempt | ❌ Blocked with error |
| Overpayment Attempt | ❌ Blocked with error |
| Quotation to Invoice | ✅ Stock deducted, quotation linked |

## Troubleshooting

**"Failed to fetch" errors:**
- Ensure Laravel dev server is running (`php artisan serve`)
- Check browser console for actual error
- Verify token is valid (try logging out and back in)

**Stock not updating:**
- Refresh the Products page after invoice operations
- Check browser Network tab for API responses

**Modal not appearing:**
- Check browser console for JavaScript errors
- Ensure Vite dev server is running (`npm run dev`)

**Authorization errors:**
- All policies have been disabled (return true)
- If seeing auth errors, check if token is in localStorage
