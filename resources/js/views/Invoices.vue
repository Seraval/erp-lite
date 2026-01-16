<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoices</h1>
      <BaseButton 
        @click="router.push('/invoices/create')" 
        variant="primary" 
        icon="fas fa-plus"
      >
        New Invoice
      </BaseButton>
    </div>

    <!-- Filters -->
    <BaseCard>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <BaseInput 
          v-model="filters.search" 
          @input="debouncedFetch" 
          type="text" 
          placeholder="Search invoices..." 
        />
        <select v-model="filters.customer_id" @change="fetchInvoices" class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
          <option value="">All Customers</option>
          <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
        </select>
        <select v-model="filters.warehouse_id" @change="fetchInvoices" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
          <option value="">All Warehouses</option>
          <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">{{ warehouse.name }}</option>
        </select>
        <select v-model="filters.status" @change="fetchInvoices" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
          <option value="">All Status</option>
          <option value="unpaid">Unpaid</option>
          <option value="partial">Partial</option>
          <option value="paid">Paid</option>
        </select>
      </div>
    </BaseCard>

    <!-- Table -->
    <BaseCard padding="none">
      <SkeletonTable v-if="loading" :rows="10" :columns="8" />
      
      <EmptyState 
        v-else-if="invoices.length === 0"
        icon="fas fa-file-invoice"
        title="No invoices found"
        description="Get started by creating your first invoice"
      />
      
      <BaseTable v-else>
        <template #header>
          <TableHeader>Invoice #</TableHeader>
          <TableHeader>Customer</TableHeader>
          <TableHeader>Date</TableHeader>
          <TableHeader>Due Date</TableHeader>
          <TableHeader>Status</TableHeader>
          <TableHeader>Total</TableHeader>
          <TableHeader>Balance</TableHeader>
          <TableHeader>Actions</TableHeader>
        </template>
        <template #body>
          <TableRow v-for="invoice in invoices" :key="invoice.id">
            <TableCell><span class="dark:text-gray-300">{{ invoice.invoice_number }}</span></TableCell>
            <TableCell><span class="dark:text-gray-300">{{ invoice.customer?.name }}</span></TableCell>
            <TableCell><span class="dark:text-gray-300">{{ formatDate(invoice.invoice_date) }}</span></TableCell>
            <TableCell><span class="dark:text-gray-300">{{ formatDate(invoice.due_date) }}</span></TableCell>
            <TableCell>
              <BaseBadge :variant="getStatusVariant(invoice.status)">
                {{ invoice.status_label }}
              </BaseBadge>
            </TableCell>
            <TableCell><span class="dark:text-gray-300">₱{{ Number(invoice.total).toFixed(2) }}</span></TableCell>
            <TableCell>
              <span :class="invoice.balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'" class="font-semibold">
                ₱{{ Number(invoice.balance).toFixed(2) }}
              </span>
            </TableCell>
            <TableCell>
              <div class="flex items-center gap-2">
                <BaseButton 
                  @click="viewInvoice(invoice)" 
                  variant="icon" 
                  size="small"
                  title="View"
                >
                  <i class="fas fa-eye"></i>
                </BaseButton>
                <BaseButton 
                  v-if="!invoice.payments || invoice.payments.length === 0"
                  @click="router.push(`/invoices/${invoice.id}/edit`)" 
                  variant="icon" 
                  size="small"
                  title="Edit"
                >
                  <i class="fas fa-edit"></i>
                </BaseButton>
                <BaseButton 
                  v-if="!invoice.payments || invoice.payments.length === 0"
                  @click="confirmDelete(invoice.id)" 
                  variant="icon" 
                  size="small"
                  title="Delete"
                >
                  <i class="fas fa-trash"></i>
                </BaseButton>
              </div>
            </TableCell>
          </TableRow>
        </template>
      </BaseTable>

      <!-- Pagination -->
      <div v-if="pagination.total > pagination.per_page" class="px-6 py-4 border-t border-gray-200 flex justify-between items-center">
        <div class="text-sm text-gray-700">
          Showing {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} to {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of {{ pagination.total }} results
        </div>
        <div class="flex space-x-2">
          <BaseButton 
            @click="changePage(pagination.current_page - 1)" 
            :disabled="pagination.current_page === 1" 
            variant="secondary" 
            size="small"
          >
            Previous
          </BaseButton>
          <BaseButton 
            @click="changePage(pagination.current_page + 1)" 
            :disabled="pagination.current_page >= Math.ceil(pagination.total / pagination.per_page)" 
            variant="secondary" 
            size="small"
          >
            Next
          </BaseButton>
        </div>
      </div>
    </BaseCard>

    <!-- Delete Confirmation Modal -->
    <BaseModal 
      v-model="showDeleteModal" 
      title="Delete Invoice"
      @confirm="deleteInvoice"
      confirmText="Delete"
      confirmVariant="danger"
    >
      <p>Are you sure you want to delete this invoice? Stock will be restored.</p>
      <p class="text-sm text-gray-500 mt-2">This action cannot be undone.</p>
    </BaseModal>

    <!-- Create/Edit Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeModal">
        <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">{{ editMode ? 'Edit Invoice' : 'New Invoice' }}</h2>
          </div>

          <form @submit.prevent="saveInvoice" class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Customer*</label>
                <select v-model="form.customer_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                  <option value="">Select Customer</option>
                  <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Warehouse*</label>
                <select v-model="form.warehouse_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                  <option value="">Select Warehouse</option>
                  <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">{{ warehouse.name }}</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Date*</label>
                <input v-model="form.invoice_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date*</label>
                <input v-model="form.due_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
              <textarea v-model="form.notes" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2"></textarea>
            </div>

            <!-- Line Items -->
            <div class="border-t border-gray-200 pt-4">
              <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-semibold text-gray-900">Line Items</h3>
                <button type="button" @click="addLineItem" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg text-sm">+ Add Item</button>
              </div>

              <div v-if="stockError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg mb-3">
                {{ stockError }}
              </div>

              <div v-for="(item, index) in form.items" :key="index" class="grid grid-cols-12 gap-2 mb-2 items-end">
                <div class="col-span-4">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Product*</label>
                  <select v-model="item.product_id" @change="updateItemPrice(item)" required class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                    <option value="">Select Product</option>
                    <option v-for="product in products" :key="product.id" :value="product.id">
                      {{ product.name }} (Stock: {{ getProductStock(product.id) }})
                    </option>
                  </select>
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Quantity*</label>
                  <input v-model.number="item.quantity" @input="calculateLineTotal(item); validateStock()" type="number" min="1" required class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Unit Price*</label>
                  <input v-model.number="item.unit_price" @input="calculateLineTotal(item)" type="number" step="0.01" min="0" required class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Discount</label>
                  <input v-model.number="item.discount" @input="calculateLineTotal(item)" type="number" step="0.01" min="0" class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                </div>
                <div class="col-span-1">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Total</label>
                  <input :value="item.line_total?.toFixed(2)" readonly class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm bg-gray-50">
                </div>
                <div class="col-span-1">
                  <button type="button" @click="removeLineItem(index)" class="w-full bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded-lg text-sm">×</button>
                </div>
              </div>
            </div>

            <!-- Totals -->
            <div class="border-t border-gray-200 pt-4 space-y-2">
              <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-700">Subtotal:</span>
                <span class="text-sm text-gray-900">₱{{ subtotal.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm font-medium text-gray-700">Tax (%):</span>
                <input v-model.number="form.tax" @input="calculateTotals" type="number" step="0.01" min="0" class="w-24 border border-gray-300 rounded-lg px-2 py-1 text-sm text-right">
              </div>
              <div class="flex justify-between text-lg font-bold">
                <span>Total:</span>
                <span>₱{{ total.toFixed(2) }}</span>
              </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
              <button type="button" @click="closeModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
              <button type="submit" :disabled="!!stockError" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg disabled:opacity-50 disabled:cursor-not-allowed">
                {{ editMode ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <!-- View Modal -->
    <Teleport to="body">
      <div v-if="showViewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeViewModal">
        <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Invoice Details</h2>
          </div>

          <div v-if="viewData" class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div><span class="font-semibold">Invoice #:</span> {{ viewData.invoice_number }}</div>
              <div><span class="font-semibold">Customer:</span> {{ viewData.customer?.name }}</div>
              <div><span class="font-semibold">Warehouse:</span> {{ viewData.warehouse?.name }}</div>
              <div><span class="font-semibold">Date:</span> {{ formatDate(viewData.invoice_date) }}</div>
              <div><span class="font-semibold">Due Date:</span> {{ formatDate(viewData.due_date) }}</div>
              <div><span class="font-semibold">Status:</span> <span :class="getStatusClass(viewData.status)" class="px-2 py-1 text-xs font-semibold rounded-full">{{ viewData.status_label }}</span></div>
            </div>

            <div v-if="viewData.notes" class="border-t border-gray-200 pt-4">
              <span class="font-semibold">Notes:</span> {{ viewData.notes }}
            </div>

            <div class="border-t border-gray-200 pt-4">
              <h3 class="font-semibold mb-2">Line Items</h3>
              <table class="min-w-full">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Product</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Qty</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Unit Price</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Discount</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="item in viewData.items" :key="item.id" class="border-t">
                    <td class="px-4 py-2 text-sm">{{ item.product?.name }}</td>
                    <td class="px-4 py-2 text-sm">{{ item.quantity }}</td>
                    <td class="px-4 py-2 text-sm">₱{{ Number(item.unit_price).toFixed(2) }}</td>
                    <td class="px-4 py-2 text-sm">₱{{ Number(item.discount).toFixed(2) }}</td>
                    <td class="px-4 py-2 text-sm">₱{{ Number(item.line_total).toFixed(2) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="border-t border-gray-200 pt-4 space-y-2">
              <div class="flex justify-between"><span>Subtotal:</span><span>₱{{ Number(viewData.subtotal).toFixed(2) }}</span></div>
              <div class="flex justify-between"><span>Tax:</span><span>₱{{ Number(viewData.tax).toFixed(2) }}</span></div>
              <div class="flex justify-between text-lg font-bold"><span>Total:</span><span>₱{{ Number(viewData.total).toFixed(2) }}</span></div>
              <div class="flex justify-between text-sm"><span>Paid:</span><span class="text-green-600">₱{{ Number(viewData.paid_amount).toFixed(2) }}</span></div>
              <div class="flex justify-between text-lg font-bold"><span>Balance:</span><span :class="viewData.balance > 0 ? 'text-red-600' : 'text-green-600'">₱{{ Number(viewData.balance).toFixed(2) }}</span></div>
            </div>

            <!-- Payments -->
            <div v-if="viewData.payments && viewData.payments.length > 0" class="border-t border-gray-200 pt-4">
              <h3 class="font-semibold mb-2">Payments</h3>
              <table class="min-w-full">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Amount</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Method</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Reference</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="payment in viewData.payments" :key="payment.id" class="border-t">
                    <td class="px-4 py-2 text-sm">{{ formatDate(payment.payment_date) }}</td>
                    <td class="px-4 py-2 text-sm">₱{{ Number(payment.amount).toFixed(2) }}</td>
                    <td class="px-4 py-2 text-sm">{{ payment.payment_method_label }}</td>
                    <td class="px-4 py-2 text-sm">{{ payment.reference_number || 'N/A' }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
              <button @click="closeViewModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Close</button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import {
  BaseButton, BaseCard, BaseBadge, BaseModal, BaseInput,
  BaseTable, TableHeader, TableCell, TableRow,
  EmptyState, SkeletonTable
} from '../components/ui';

const router = useRouter();

const invoices = ref([]);
const customers = ref([]);
const warehouses = ref([]);
const products = ref([]);
const loading = ref(false);
const showModal = ref(false);
const showViewModal = ref(false);
const showDeleteModal = ref(false);
const deleteId = ref(null);
const editMode = ref(false);
const viewData = ref(null);
const stockError = ref('');

const filters = ref({
  search: '',
  customer_id: '',
  warehouse_id: '',
  status: '',
});

const pagination = ref({
  current_page: 1,
  per_page: 25,
  total: 0,
});

const form = ref({
  customer_id: '',
  warehouse_id: '',
  invoice_date: new Date().toISOString().split('T')[0],
  due_date: '',
  notes: '',
  tax: 0,
  items: [],
});

let debounceTimer = null;
const debouncedFetch = () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => fetchInvoices(), 300);
};

const subtotal = computed(() => {
  return form.value.items.reduce((sum, item) => sum + (item.line_total || 0), 0);
});

const total = computed(() => {
  const taxAmount = subtotal.value * (form.value.tax / 100);
  return subtotal.value + taxAmount;
});

const getProductStock = (productId) => {
  if (!form.value.warehouse_id) return '?';
  const product = products.value.find(p => p.id === productId);
  if (!product || !product.inventory) return 0;
  const inventory = product.inventory.find(inv => inv.warehouse_id === form.value.warehouse_id);
  return inventory ? inventory.quantity_on_hand : 0;
};

const validateStock = () => {
  stockError.value = '';
  if (!form.value.warehouse_id) return;

  for (const item of form.value.items) {
    if (!item.product_id || !item.quantity) continue;
    
    const availableStock = getProductStock(item.product_id);
    if (item.quantity > availableStock) {
      const product = products.value.find(p => p.id === item.product_id);
      stockError.value = `Insufficient stock for ${product?.name}. Available: ${availableStock}, Required: ${item.quantity}`;
      return;
    }
  }
};

const fetchInvoices = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.current_page,
      per_page: pagination.value.per_page,
      ...filters.value,
    };
    const response = await axios.get('/api/invoices', { params });
    invoices.value = response.data.data;
    if (response.data.meta) {
      pagination.value = response.data.meta;
    }
  } catch (error) {
    console.error('Error fetching invoices:', error);
    alert(error.response?.data?.message || 'Failed to fetch invoices');
  } finally {
    loading.value = false;
  }
};

const fetchCustomers = async () => {
  try {
    const response = await axios.get('/api/customers');
    customers.value = Array.isArray(response.data.data) ? response.data.data : response.data.data.data || [];
  } catch (error) {
    console.error('Error fetching customers:', error);
  }
};

const fetchWarehouses = async () => {
  try {
    const response = await axios.get('/api/warehouses');
    warehouses.value = Array.isArray(response.data.data) ? response.data.data : response.data.data.data || [];
  } catch (error) {
    console.error('Error fetching warehouses:', error);
  }
};

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products');
    products.value = Array.isArray(response.data.data) ? response.data.data : response.data.data.data || [];
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

const openCreateModal = () => {
  editMode.value = false;
  form.value = {
    customer_id: '',
    warehouse_id: '',
    invoice_date: new Date().toISOString().split('T')[0],
    due_date: '',
    notes: '',
    tax: 0,
    items: [],
  };
  stockError.value = '';
  showModal.value = true;
};

const editInvoice = async (invoice) => {
  try {
    const response = await axios.get(`/api/invoices/${invoice.id}`);
    const data = response.data.data;
    
    editMode.value = true;
    form.value = {
      id: data.id,
      customer_id: data.customer_id,
      warehouse_id: data.warehouse_id,
      invoice_date: data.invoice_date,
      due_date: data.due_date,
      notes: data.notes || '',
      tax: data.tax || 0,
      items: data.items.map(item => ({
        id: item.id,
        product_id: item.product_id,
        quantity: item.quantity,
        unit_price: item.unit_price,
        discount: item.discount || 0,
        line_total: item.line_total,
      })),
    };
    stockError.value = '';
    showModal.value = true;
  } catch (error) {
    console.error('Error fetching invoice:', error);
    alert('Failed to load invoice');
  }
};

const viewInvoice = async (invoice) => {
  try {
    const response = await axios.get(`/api/invoices/${invoice.id}`);
    viewData.value = response.data.data;
    showViewModal.value = true;
  } catch (error) {
    console.error('Error fetching invoice:', error);
    alert('Failed to load invoice');
  }
};

const saveInvoice = async () => {
  if (stockError.value) {
    alert(stockError.value);
    return;
  }

  try {
    const payload = {
      ...form.value,
      subtotal: subtotal.value,
      total: total.value,
    };

    if (editMode.value) {
      await axios.put(`/api/invoices/${form.value.id}`, payload);
      alert('Invoice updated successfully! Stock has been adjusted.');
    } else {
      await axios.post('/api/invoices', payload);
      alert('Invoice created successfully! Stock has been deducted.');
    }
    
    closeModal();
    fetchInvoices();
    fetchProducts(); // Refresh to get updated stock
  } catch (error) {
    console.error('Error saving invoice:', error);
    alert(error.response?.data?.message || 'Failed to save invoice');
  }
};

const confirmDelete = (id) => {
  deleteId.value = id;
  showDeleteModal.value = true;
};

const deleteInvoice = async () => {
  if (!deleteId.value) return;
  
  try {
    await axios.delete(`/api/invoices/${deleteId.value}`);
    alert('Invoice deleted successfully! Stock has been restored.');
    showDeleteModal.value = false;
    deleteId.value = null;
    fetchInvoices();
    fetchProducts(); // Refresh to get updated stock
  } catch (error) {
    console.error('Error deleting invoice:', error);
    alert(error.response?.data?.message || 'Failed to delete invoice. Invoice may have payments.');
  }
};

const addLineItem = () => {
  form.value.items.push({
    product_id: '',
    quantity: 1,
    unit_price: 0,
    discount: 0,
    line_total: 0,
  });
};

const removeLineItem = (index) => {
  form.value.items.splice(index, 1);
  validateStock();
};

const updateItemPrice = (item) => {
  const product = products.value.find(p => p.id === item.product_id);
  if (product) {
    item.unit_price = product.unit_price;
    calculateLineTotal(item);
  }
  validateStock();
};

const calculateLineTotal = (item) => {
  const subtotal = (item.quantity || 0) * (item.unit_price || 0);
  item.line_total = subtotal - (item.discount || 0);
};

const calculateTotals = () => {
  // Totals are computed properties
};

const closeModal = () => {
  showModal.value = false;
  stockError.value = '';
};

const closeViewModal = () => {
  showViewModal.value = false;
  viewData.value = null;
};

const changePage = (page) => {
  pagination.value.current_page = page;
  fetchInvoices();
};

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const getStatusClass = (status) => {
  const classes = {
    unpaid: 'bg-red-100 text-red-800',
    partial: 'bg-yellow-100 text-yellow-800',
    paid: 'bg-green-100 text-green-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusVariant = (status) => {
  const variants = {
    unpaid: 'danger',
    partial: 'warning',
    paid: 'success',
  };
  return variants[status] || 'secondary';
};

onMounted(() => {
  fetchInvoices();
  fetchCustomers();
  fetchWarehouses();
  fetchProducts();
});
</script>
