<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Quotations</h1>
      <BaseButton 
        @click="router.push('/quotations/create')" 
        variant="primary" 
        icon="fas fa-plus"
      >
        New Quotation
      </BaseButton>
    </div>

    <!-- Filters -->
    <BaseCard>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <BaseInput 
          v-model="filters.search" 
          @input="debouncedFetch" 
          type="text" 
          placeholder="Search quotations..." 
        />
        <select v-model="filters.customer_id" @change="fetchQuotations" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
          <option value="">All Customers</option>
          <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
        </select>
        <select v-model="filters.status" @change="fetchQuotations" class="border border-gray-300 rounded-lg px-4 py-2">
          <option value="">All Status</option>
          <option value="draft">Draft</option>
          <option value="sent">Sent</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
          <option value="expired">Expired</option>
        </select>
      </div>
    </BaseCard>

    <!-- Table -->
    <BaseCard padding="none">
      <SkeletonTable v-if="loading" :rows="10" :columns="8" />
      
      <EmptyState 
        v-else-if="quotations.length === 0"
        icon="fas fa-file-alt"
        title="No quotations found"
        description="Get started by creating your first quotation"
      />
      
      <BaseTable v-else>
        <template #header>
          <TableHeader>Quotation #</TableHeader>
          <TableHeader>Customer</TableHeader>
          <TableHeader>Date</TableHeader>
          <TableHeader>Expiry Date</TableHeader>
          <TableHeader>Status</TableHeader>
          <TableHeader>Total</TableHeader>
          <TableHeader>Actions</TableHeader>
        </template>
        <template #body>
          <TableRow v-for="quotation in quotations" :key="quotation.id">
            <TableCell>{{ quotation.quotation_number }}</TableCell>
            <TableCell>{{ quotation.customer?.name }}</TableCell>
            <TableCell>{{ formatDate(quotation.quotation_date) }}</TableCell>
            <TableCell>{{ formatDate(quotation.expiry_date) }}</TableCell>
            <TableCell>
              <BaseBadge :variant="getStatusVariant(quotation.status)">
                {{ quotation.status_label }}
              </BaseBadge>
            </TableCell>
            <TableCell>₱{{ Number(quotation.total).toFixed(2) }}</TableCell>
            <TableCell>
              <div class="flex items-center gap-2">
                <BaseButton 
                  @click="viewQuotation(quotation)" 
                  variant="icon" 
                  size="small"
                  title="View"
                >
                  <i class="fas fa-eye"></i>
                </BaseButton>
                <BaseButton 
                  @click="router.push(`/quotations/${quotation.id}/edit`)" 
                  variant="icon" 
                  size="small"
                  title="Edit"
                >
                  <i class="fas fa-edit"></i>
                </BaseButton>
                <BaseButton 
                  v-if="quotation.status === 'approved'"
                  @click="convertToInvoice(quotation)" 
                  variant="icon" 
                  size="small"
                  title="Convert to Invoice"
                >
                  <i class="fas fa-exchange-alt"></i>
                </BaseButton>
                <BaseButton 
                  @click="confirmDelete(quotation.id)" 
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
      title="Delete Quotation"
      size="small"
    >
      <div class="text-center">
        <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
        <p class="text-gray-600 mb-6">Are you sure you want to delete this quotation?</p>
        <p class="text-sm text-gray-500">This action cannot be undone.</p>
      </div>
      
      <template #footer>
        <BaseButton variant="secondary" @click="showDeleteModal = false">Cancel</BaseButton>
        <BaseButton variant="danger" @click="deleteQuotation">Delete</BaseButton>
      </template>
    </BaseModal>

    <!-- Create/Edit Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeModal">
        <div class="bg-white rounded-xl shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">{{ editMode ? 'Edit Quotation' : 'New Quotation' }}</h2>
          </div>

          <form @submit.prevent="saveQuotation" class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Customer*</label>
                <select v-model="form.customer_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                  <option value="">Select Customer</option>
                  <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quotation Date*</label>
                <input v-model="form.quotation_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date*</label>
                <input v-model="form.expiry_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status*</label>
                <select v-model="form.status" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                  <option value="draft">Draft</option>
                  <option value="sent">Sent</option>
                  <option value="approved">Approved</option>
                  <option value="rejected">Rejected</option>
                  <option value="expired">Expired</option>
                </select>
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

              <div v-for="(item, index) in form.items" :key="index" class="grid grid-cols-12 gap-2 mb-2 items-end">
                <div class="col-span-4">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Product*</label>
                  <select v-model="item.product_id" @change="updateItemPrice(item)" required class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
                    <option value="">Select Product</option>
                    <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                  </select>
                </div>
                <div class="col-span-2">
                  <label class="block text-xs font-medium text-gray-700 mb-1">Quantity*</label>
                  <input v-model.number="item.quantity" @input="calculateLineTotal(item)" type="number" min="1" required class="w-full border border-gray-300 rounded-lg px-2 py-1 text-sm">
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
              <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">{{ editMode ? 'Update' : 'Create' }}</button>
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
            <h2 class="text-xl font-bold text-gray-900">Quotation Details</h2>
          </div>

          <div v-if="viewData" class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div><span class="font-semibold">Quotation #:</span> {{ viewData.quotation_number }}</div>
              <div><span class="font-semibold">Customer:</span> {{ viewData.customer?.name }}</div>
              <div><span class="font-semibold">Date:</span> {{ formatDate(viewData.quotation_date) }}</div>
              <div><span class="font-semibold">Expiry:</span> {{ formatDate(viewData.expiry_date) }}</div>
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
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
              <button @click="closeViewModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Close</button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Convert to Invoice Modal -->
    <Teleport to="body">
      <div v-if="showConvertModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeConvertModal">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full">
          <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Convert Quotation to Invoice</h2>
          </div>

          <div v-if="convertData" class="p-6 space-y-4">
            <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
              <h3 class="font-semibold text-blue-900 mb-2">Quotation Details</h3>
              <div class="grid grid-cols-2 gap-2 text-sm">
                <div><span class="text-blue-700">Quotation #:</span> {{ convertData.quotation_number }}</div>
                <div><span class="text-blue-700">Customer:</span> {{ convertData.customer?.name }}</div>
                <div><span class="text-blue-700">Items:</span> {{ convertData.items?.length }} item(s)</div>
                <div><span class="text-blue-700">Total:</span> ₱{{ Number(convertData.total).toFixed(2) }}</div>
              </div>
            </div>

            <form @submit.prevent="confirmConvert" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Warehouse* <span class="text-xs text-gray-500">(for stock deduction)</span></label>
                <select v-model="convertForm.warehouse_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                  <option value="">Select Warehouse</option>
                  <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">{{ warehouse.name }}</option>
                </select>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Date*</label>
                  <input v-model="convertForm.invoice_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Due Date*</label>
                  <input v-model="convertForm.due_date" type="date" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>
              </div>

              <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm">
                <strong>⚠️ Important:</strong> Converting this quotation will create an invoice and deduct stock from the selected warehouse. Ensure sufficient stock is available.
              </div>

              <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <button type="button" @click="closeConvertModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">Convert to Invoice</button>
              </div>
            </form>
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

const quotations = ref([]);
const customers = ref([]);
const warehouses = ref([]);
const products = ref([]);
const loading = ref(false);
const showModal = ref(false);
const showViewModal = ref(false);
const showConvertModal = ref(false);
const showDeleteModal = ref(false);
const deleteId = ref(null);
const editMode = ref(false);
const viewData = ref(null);
const convertData = ref(null);

const filters = ref({
  search: '',
  customer_id: '',
  status: '',
});

const pagination = ref({
  current_page: 1,
  per_page: 25,
  total: 0,
});

const form = ref({
  customer_id: '',
  quotation_date: new Date().toISOString().split('T')[0],
  expiry_date: '',
  status: 'draft',
  notes: '',
  tax: 0,
  items: [],
});

const convertForm = ref({
  warehouse_id: '',
  invoice_date: '',
  due_date: '',
});

let debounceTimer = null;
const debouncedFetch = () => {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(() => fetchQuotations(), 300);
};

const subtotal = computed(() => {
  return form.value.items.reduce((sum, item) => sum + (item.line_total || 0), 0);
});

const total = computed(() => {
  const taxAmount = subtotal.value * (form.value.tax / 100);
  return subtotal.value + taxAmount;
});

const fetchQuotations = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.current_page,
      per_page: pagination.value.per_page,
      ...filters.value,
    };
    const response = await axios.get('/api/quotations', { params });
    quotations.value = response.data.data;
    if (response.data.meta) {
      pagination.value = response.data.meta;
    }
  } catch (error) {
    console.error('Error fetching quotations:', error);
    alert(error.response?.data?.message || 'Failed to fetch quotations');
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

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products');
    products.value = Array.isArray(response.data.data) ? response.data.data : response.data.data.data || [];
  } catch (error) {
    console.error('Error fetching products:', error);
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

const openCreateModal = () => {
  editMode.value = false;
  form.value = {
    customer_id: '',
    quotation_date: new Date().toISOString().split('T')[0],
    expiry_date: '',
    status: 'draft',
    notes: '',
    tax: 0,
    items: [],
  };
  showModal.value = true;
};

const editQuotation = async (quotation) => {
  try {
    const response = await axios.get(`/api/quotations/${quotation.id}`);
    const data = response.data.data;
    
    editMode.value = true;
    form.value = {
      id: data.id,
      customer_id: data.customer_id,
      quotation_date: data.quotation_date,
      expiry_date: data.expiry_date,
      status: data.status,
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
    showModal.value = true;
  } catch (error) {
    console.error('Error fetching quotation:', error);
    alert('Failed to load quotation');
  }
};

const viewQuotation = async (quotation) => {
  try {
    const response = await axios.get(`/api/quotations/${quotation.id}`);
    viewData.value = response.data.data;
    showViewModal.value = true;
  } catch (error) {
    console.error('Error fetching quotation:', error);
    alert('Failed to load quotation');
  }
};

const saveQuotation = async () => {
  try {
    const payload = {
      ...form.value,
      subtotal: subtotal.value,
      total: total.value,
    };

    if (editMode.value) {
      await axios.put(`/api/quotations/${form.value.id}`, payload);
      alert('Quotation updated successfully');
    } else {
      await axios.post('/api/quotations', payload);
      alert('Quotation created successfully');
    }
    
    closeModal();
    fetchQuotations();
  } catch (error) {
    console.error('Error saving quotation:', error);
    alert(error.response?.data?.message || 'Failed to save quotation');
  }
};

const confirmDelete = (id) => {
  deleteId.value = id;
  showDeleteModal.value = true;
};

const deleteQuotation = async () => {
  try {
    await axios.delete(`/api/quotations/${deleteId.value}`);
    alert('Quotation deleted successfully');
    showDeleteModal.value = false;
    deleteId.value = null;
    fetchQuotations();
  } catch (error) {
    console.error('Error deleting quotation:', error);
    alert(error.response?.data?.message || 'Failed to delete quotation');
  }
};

const convertToInvoice = async (quotation) => {
  try {
    const response = await axios.get(`/api/quotations/${quotation.id}`);
    convertData.value = response.data.data;
    convertForm.value = {
      warehouse_id: '',
      invoice_date: new Date().toISOString().split('T')[0],
      due_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
    };
    showConvertModal.value = true;
  } catch (error) {
    console.error('Error loading quotation:', error);
    alert('Failed to load quotation for conversion');
  }
};

const confirmConvert = async () => {
  if (!convertForm.value.warehouse_id) {
    alert('Please select a warehouse');
    return;
  }

  try {
    const response = await axios.post(`/api/quotations/${convertData.value.id}/convert`, convertForm.value);
    alert(`Quotation converted to invoice successfully! Invoice #: ${response.data.data.invoice_number}`);
    closeConvertModal();
    fetchQuotations();
  } catch (error) {
    console.error('Error converting quotation:', error);
    alert(error.response?.data?.message || 'Failed to convert quotation. Check stock availability.');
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
};

const updateItemPrice = (item) => {
  const product = products.value.find(p => p.id === item.product_id);
  if (product) {
    item.unit_price = product.unit_price;
    calculateLineTotal(item);
  }
};

const calculateLineTotal = (item) => {
  const subtotal = (item.quantity || 0) * (item.unit_price || 0);
  item.line_total = subtotal - (item.discount || 0);
};

const calculateTotals = () => {
  // Totals are computed properties, just trigger reactivity
};

const closeModal = () => {
  showModal.value = false;
};

const closeViewModal = () => {
  showViewModal.value = false;
  viewData.value = null;
};

const closeConvertModal = () => {
  showConvertModal.value = false;
  convertData.value = null;
};

const changePage = (page) => {
  pagination.value.current_page = page;
  fetchQuotations();
};

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const getStatusVariant = (status) => {
  const variants = {
    draft: 'secondary',
    sent: 'info',
    approved: 'success',
    rejected: 'danger',
    expired: 'warning',
  };
  return variants[status] || 'secondary';
};

const getStatusClass = (status) => {
  const classes = {
    draft: 'bg-gray-100 text-gray-800',
    sent: 'bg-blue-100 text-blue-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
    expired: 'bg-yellow-100 text-yellow-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

onMounted(() => {
  fetchQuotations();
  fetchCustomers();
  fetchWarehouses();
  fetchProducts();
});
</script>
