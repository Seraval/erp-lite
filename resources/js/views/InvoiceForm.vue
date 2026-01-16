<template>
  <div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <BaseButton @click="router.push('/invoices')" variant="secondary" size="sm" class="!p-2.5" title="Back to invoices">
          <i class="fas fa-arrow-left text-xl"></i>
        </BaseButton>
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ editMode ? 'Edit Invoice' : 'New Invoice' }}</h1>
          <p class="text-gray-600 dark:text-gray-400 mt-1">{{ editMode ? `Editing ${form.invoice_number}` : 'Create a new invoice for customer' }}</p>
        </div>
      </div>
      <BaseButton @click="router.push('/invoices')" variant="secondary">
        Cancel
      </BaseButton>
    </div>

    <!-- Form -->
    <form @submit.prevent="saveInvoice" class="space-y-6">
      <!-- Basic Information Card -->
      <BaseCard title="Basic Information">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Customer*</label>
            <select v-model="form.customer_id" required :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
              <option value="">Select Customer</option>
              <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Warehouse*</label>
            <select v-model="form.warehouse_id" required :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
              <option value="">Select Warehouse</option>
              <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">{{ warehouse.name }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quotation (Optional)</label>
            <select v-model="form.quotation_id" @change="loadQuotationItems" :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
              <option value="">None</option>
              <option v-for="quotation in quotations" :key="quotation.id" :value="quotation.id">{{ quotation.quotation_number }}</option>
            </select>
          </div>
          <div>
            <BaseInput v-model="form.invoice_date" label="Invoice Date*" type="date" required />
          </div>
          <div>
            <BaseInput v-model="form.due_date" label="Due Date*" type="date" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea v-model="form.notes" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
          </div>
        </div>
      </BaseCard>

      <!-- Line Items Card -->
      <BaseCard>
        <template #header>
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Line Items</h3>
            <BaseButton type="button" @click="addItem" :disabled="editMode" variant="primary">
              <i class="fas fa-plus"></i>
              Add Item
            </BaseButton>
          </div>
        </template>

        <div class="space-y-3">
          <div v-for="(item, index) in form.items" :key="index" class="flex gap-3 items-start p-4 bg-gray-50 rounded-lg">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-6 gap-3">
              <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-1">Product*</label>
                <select v-model="item.product_id" @change="loadProductDetails(index)" required :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                  <option value="">Select Product</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }} ({{ product.sku }})</option>
                </select>
                <p v-if="item.available_stock !== undefined" class="text-xs mt-1" :class="item.available_stock >= item.quantity ? 'text-green-600' : 'text-red-600'">
                  Available: {{ item.available_stock }} units
                </p>
              </div>
              <div>
                <BaseInput v-model.number="item.quantity" @input="calculateItemTotal(index)" label="Quantity*" type="number" min="1" required :disabled="editMode" size="sm" />
              </div>
              <div>
                <BaseInput v-model.number="item.unit_price" @input="calculateItemTotal(index)" label="Unit Price*" type="number" step="0.01" min="0" required size="sm" />
              </div>
              <div>
                <BaseInput v-model.number="item.discount" @input="calculateItemTotal(index)" label="Discount" type="number" step="0.01" min="0" size="sm" />
              </div>
              <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Subtotal</label>
                <input :value="item.subtotal.toFixed(2)" readonly class="w-full border border-gray-300 bg-gray-100 rounded-lg px-3 py-2 text-sm font-medium" />
              </div>
            </div>
            <button v-if="!editMode" type="button" @click="removeItem(index)" class="mt-7 text-red-600 hover:text-red-800 p-2">
              <i class="fas fa-trash"></i>
            </button>
          </div>

          <div v-if="form.items.length === 0" class="text-center py-8 text-gray-500">
            <i class="fas fa-box-open text-4xl mb-2"></i>
            <p>No items added yet. Click "Add Item" to get started.</p>
          </div>
        </div>
      </BaseCard>

      <!-- Summary Card -->
      <BaseCard title="Summary">
        <div class="space-y-2 max-w-md ml-auto">
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Subtotal:</span>
            <span class="font-medium">₱{{ form.subtotal.toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-sm items-center">
            <span class="text-gray-600">Tax:</span>
            <div class="flex items-center gap-2">
              <input v-model.number="form.tax" @input="calculateTotals" type="number" step="0.01" min="0" class="w-24 border border-gray-300 rounded px-2 py-1 text-sm text-right" />
            </div>
          </div>
          <div class="border-t border-gray-200 pt-2 flex justify-between">
            <span class="text-lg font-semibold text-gray-900">Total:</span>
            <span class="text-lg font-bold text-blue-600">₱{{ form.total.toFixed(2) }}</span>
          </div>
        </div>
      </BaseCard>

      <!-- Actions -->
      <div class="flex justify-end gap-3 pb-6">
        <BaseButton type="button" @click="router.push('/invoices')" variant="secondary">
          Cancel
        </BaseButton>
        <BaseButton type="submit" :disabled="saving || form.items.length === 0" variant="primary" :loading="saving">
          <i class="fas fa-save" v-if="!saving"></i>
          {{ saving ? 'Saving...' : (editMode ? 'Update Invoice' : 'Create Invoice') }}
        </BaseButton>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';
import BaseButton from '../components/ui/BaseButton.vue';
import BaseInput from '../components/ui/BaseInput.vue';
import BaseCard from '../components/ui/BaseCard.vue';

const router = useRouter();
const route = useRoute();

const editMode = computed(() => !!route.params.id);
const saving = ref(false);
const customers = ref([]);
const warehouses = ref([]);
const products = ref([]);
const quotations = ref([]);

const form = reactive({
  customer_id: '',
  warehouse_id: '',
  quotation_id: '',
  invoice_date: new Date().toISOString().split('T')[0],
  due_date: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
  notes: '',
  items: [],
  subtotal: 0,
  tax: 0,
  total: 0,
  invoice_number: ''
});

onMounted(async () => {
  await Promise.all([fetchCustomers(), fetchWarehouses(), fetchProducts(), fetchQuotations()]);
  if (editMode.value) {
    await fetchInvoice();
  }
});

const fetchCustomers = async () => {
  try {
    const response = await axios.get('/api/customers');
    customers.value = response.data.data;
  } catch (error) {
    console.error('Error fetching customers:', error);
  }
};

const fetchWarehouses = async () => {
  try {
    const response = await axios.get('/api/warehouses');
    warehouses.value = response.data.data;
  } catch (error) {
    console.error('Error fetching warehouses:', error);
  }
};

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products');
    products.value = response.data.data;
  } catch (error) {
    console.error('Error fetching products:', error);
  }
};

const fetchQuotations = async () => {
  try {
    const response = await axios.get('/api/quotations');
    quotations.value = response.data.data;
  } catch (error) {
    console.error('Error fetching quotations:', error);
  }
};

const fetchInvoice = async () => {
  try {
    const response = await axios.get(`/api/invoices/${route.params.id}`);
    const invoice = response.data.data;
    Object.assign(form, {
      invoice_number: invoice.invoice_number,
      customer_id: invoice.customer_id,
      warehouse_id: invoice.warehouse_id,
      quotation_id: invoice.quotation_id || '',
      invoice_date: invoice.invoice_date,
      due_date: invoice.due_date,
      notes: invoice.notes || '',
      subtotal: invoice.subtotal,
      tax: invoice.tax,
      total: invoice.total,
      items: invoice.items.map(item => ({
        id: item.id,
        product_id: item.product_id,
        quantity: item.quantity,
        unit_price: item.unit_price,
        discount: item.discount || 0,
        subtotal: item.subtotal
      }))
    });
  } catch (error) {
    console.error('Error fetching invoice:', error);
    alert('Failed to load invoice');
    router.push('/invoices');
  }
};

const loadQuotationItems = async () => {
  if (!form.quotation_id) return;
  
  try {
    const response = await axios.get(`/api/quotations/${form.quotation_id}`);
    const quotation = response.data.data;
    
    form.customer_id = quotation.customer_id;
    form.warehouse_id = quotation.warehouse_id;
    form.items = quotation.items.map(item => ({
      product_id: item.product_id,
      quantity: item.quantity,
      unit_price: item.unit_price,
      discount: 0,
      subtotal: item.subtotal,
      available_stock: undefined
    }));
    
    // Load stock info for each item
    form.items.forEach((item, index) => loadProductDetails(index));
    calculateTotals();
  } catch (error) {
    console.error('Error loading quotation:', error);
    alert('Failed to load quotation items');
  }
};

const addItem = () => {
  form.items.push({
    product_id: '',
    quantity: 1,
    unit_price: 0,
    discount: 0,
    subtotal: 0,
    available_stock: undefined
  });
};

const removeItem = (index) => {
  form.items.splice(index, 1);
  calculateTotals();
};

const loadProductDetails = async (index) => {
  const product = products.value.find(p => p.id === form.items[index].product_id);
  if (product && form.warehouse_id) {
    form.items[index].unit_price = product.price || 0;
    
    // Fetch available stock
    try {
      const response = await axios.get(`/api/inventory/${form.warehouse_id}/${product.id}`);
      form.items[index].available_stock = response.data.data.quantity || 0;
    } catch (error) {
      form.items[index].available_stock = 0;
    }
    
    calculateItemTotal(index);
  }
};

const calculateItemTotal = (index) => {
  const item = form.items[index];
  const baseAmount = (item.quantity || 0) * (item.unit_price || 0);
  item.subtotal = baseAmount - (item.discount || 0);
  calculateTotals();
};

const calculateTotals = () => {
  form.subtotal = form.items.reduce((sum, item) => sum + item.subtotal, 0);
  form.total = form.subtotal + (form.tax || 0);
};

const saveInvoice = async () => {
  if (form.items.length === 0) {
    alert('Please add at least one item');
    return;
  }

  // Check stock availability
  const insufficientStock = form.items.find(item => item.available_stock !== undefined && item.quantity > item.available_stock);
  if (insufficientStock && !editMode.value) {
    alert('Insufficient stock for one or more items');
    return;
  }

  saving.value = true;
  try {
    if (editMode.value) {
      await axios.put(`/api/invoices/${route.params.id}`, form);
      alert('Invoice updated successfully!');
    } else {
      await axios.post('/api/invoices', form);
      alert('Invoice created successfully!');
    }
    router.push('/invoices');
  } catch (error) {
    console.error('Error saving invoice:', error);
    alert(error.response?.data?.message || 'Failed to save invoice');
  } finally {
    saving.value = false;
  }
};
</script>
