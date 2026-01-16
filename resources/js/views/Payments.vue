<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Payments</h1>
      <BaseButton @click="router.push('/payments/create')" variant="primary" icon="fas fa-plus">
        Record Payment
      </BaseButton>
    </div>

    <!-- Filters -->
    <BaseCard>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <select v-model="filters.customer_id" @change="fetchPayments" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
          <option value="">All Customers</option>
          <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
        </select>
        <select v-model="filters.payment_method" @change="fetchPayments" class="border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
          <option value="">All Payment Methods</option>
          <option value="cash">Cash</option>
          <option value="check">Check</option>
          <option value="bank_transfer">Bank Transfer</option>
        </select>
        <BaseInput 
          v-model="filters.from_date" 
          @change="fetchPayments" 
          type="date" 
          placeholder="From Date"
        />
        <BaseInput 
          v-model="filters.to_date" 
          @change="fetchPayments" 
          type="date" 
          placeholder="To Date"
        />
      </div>
    </BaseCard>

    <!-- Table -->
    <SkeletonTable v-if="loading" :columns="7" :rows="5" />
    
    <EmptyState 
      v-else-if="payments.length === 0"
      icon="fas fa-money-bill-wave"
      title="No payments found"
      description="No payment records match your current filters"
    />

    <BaseTable v-else :columns="tableColumns" :data="payments">
      <template #payment_date="{ row }">
        {{ formatDate(row.payment_date) }}
      </template>
      
      <template #invoice="{ row }">
        {{ row.invoice?.invoice_number }}
      </template>
      
      <template #customer="{ row }">
        {{ row.invoice?.customer?.name }}
      </template>
      
      <template #amount="{ row }">
        <span class="font-semibold text-green-600 dark:text-green-400">₱{{ Number(row.amount).toFixed(2) }}</span>
      </template>
      
      <template #payment_method="{ row }">
        <BaseBadge :variant="getPaymentMethodVariant(row.payment_method)">
          {{ row.payment_method_label }}
        </BaseBadge>
      </template>
      
      <template #reference="{ row }">
        {{ row.reference_number || 'N/A' }}
      </template>
      
      <template #actions="{ row }">
        <div class="space-x-2">
          <BaseButton @click="viewPayment(row)" variant="ghost" size="sm">
            View
          </BaseButton>
          <BaseButton @click="confirmDelete(row.id)" variant="danger-ghost" size="sm">
            Delete
          </BaseButton>
        </div>
      </template>
    </BaseTable>

    <!-- Pagination -->
    <div v-if="!loading && pagination.total > pagination.per_page" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 px-6 py-4 flex justify-between items-center">
      <div class="text-sm text-gray-700 dark:text-gray-300">
        Showing {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} to {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of {{ pagination.total }} results
      </div>
      <div class="flex space-x-2">
        <BaseButton @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page === 1" variant="outline" size="sm">
          Previous
        </BaseButton>
        <BaseButton @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= Math.ceil(pagination.total / pagination.per_page)" variant="outline" size="sm">
          Next
        </BaseButton>
      </div>
    </div>

    <!-- Create Modal -->
    <Teleport to="body">
      <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50" @click.self="closeModal">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-2xl w-full">
          <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Record Payment</h2>
          </div>

          <form @submit.prevent="savePayment" class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Select Invoice*</label>
                <select v-model="form.invoice_id" @change="loadInvoiceDetails" required class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
                  <option value="">Select Invoice</option>
                  <option v-for="invoice in unpaidInvoices" :key="invoice.id" :value="invoice.id">
                    {{ invoice.invoice_number }} - {{ invoice.customer?.name }} (Balance: ₱{{ Number(invoice.balance).toFixed(2) }})
                  </option>
                </select>
              </div>

              <div v-if="selectedInvoice" class="col-span-2 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                <h3 class="font-semibold text-blue-900 dark:text-blue-300 mb-2">Invoice Details</h3>
                <div class="grid grid-cols-2 gap-2 text-sm">
                  <div><span class="text-blue-700 dark:text-blue-400">Customer:</span> <span class="dark:text-gray-300">{{ selectedInvoice.customer?.name }}</span></div>
                  <div><span class="text-blue-700 dark:text-blue-400">Total:</span> <span class="dark:text-gray-300">₱{{ Number(selectedInvoice.total).toFixed(2) }}</span></div>
                  <div><span class="text-blue-700 dark:text-blue-400">Paid:</span> <span class="dark:text-gray-300">₱{{ Number(selectedInvoice.paid_amount).toFixed(2) }}</span></div>
                  <div><span class="text-blue-700 dark:text-blue-400 font-semibold">Balance:</span> <span class="font-semibold text-red-600 dark:text-red-400">₱{{ Number(selectedInvoice.balance).toFixed(2) }}</span></div>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Date*</label>
                <input v-model="form.payment_date" type="date" required class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Amount*</label>
                <input v-model.number="form.amount" @input="validateAmount" type="number" step="0.01" min="0.01" required class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
                <span v-if="amountError" class="text-xs text-red-600 dark:text-red-400">{{ amountError }}</span>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payment Method*</label>
                <select v-model="form.payment_method" required class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
                  <option value="">Select Method</option>
                  <option value="cash">Cash</option>
                  <option value="check">Check</option>
                  <option value="bank_transfer">Bank Transfer</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reference Number</label>
                <input v-model="form.reference_number" type="text" placeholder="Check #, Transfer ID, etc." class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2">
              </div>

              <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes</label>
                <textarea v-model="form.notes" rows="2" class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg px-4 py-2"></textarea>
              </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
              <button type="button" @click="closeModal" class="px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">Cancel</button>
              <button type="submit" :disabled="!!amountError" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg disabled:opacity-50 disabled:cursor-not-allowed">Record Payment</button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <!-- View Modal -->
    <BaseModal
      v-model="showViewModal"
      title="Payment Details"
      size="lg"
    >
      <div v-if="viewData" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div><span class="font-semibold dark:text-gray-300">Payment Date:</span> <span class="dark:text-gray-400">{{ formatDate(viewData.payment_date) }}</span></div>
          <div><span class="font-semibold dark:text-gray-300">Amount:</span> <span class="text-green-600 dark:text-green-400 font-semibold">₱{{ Number(viewData.amount).toFixed(2) }}</span></div>
          <div><span class="font-semibold dark:text-gray-300">Payment Method:</span> <span class="dark:text-gray-400">{{ viewData.payment_method_label }}</span></div>
          <div><span class="font-semibold dark:text-gray-300">Reference:</span> <span class="dark:text-gray-400">{{ viewData.reference_number || 'N/A' }}</span></div>
        </div>

        <div v-if="viewData.notes" class="border-t border-gray-200 dark:border-gray-700 pt-4">
          <span class="font-semibold dark:text-gray-300">Notes:</span> <span class="dark:text-gray-400">{{ viewData.notes }}</span>
        </div>

        <div v-if="viewData.invoice" class="border-t border-gray-200 dark:border-gray-700 pt-4">
          <h3 class="font-semibold dark:text-gray-200 mb-2">Invoice Information</h3>
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div><span class="font-semibold dark:text-gray-300">Invoice #:</span> <span class="dark:text-gray-400">{{ viewData.invoice.invoice_number }}</span></div>
            <div><span class="font-semibold dark:text-gray-300">Customer:</span> <span class="dark:text-gray-400">{{ viewData.invoice.customer?.name }}</span></div>
            <div><span class="font-semibold dark:text-gray-300">Total:</span> <span class="dark:text-gray-400">₱{{ Number(viewData.invoice.total).toFixed(2) }}</span></div>
            <div><span class="font-semibold dark:text-gray-300">Balance:</span> <span :class="viewData.invoice.balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'">₱{{ Number(viewData.invoice.balance).toFixed(2) }}</span></div>
          </div>
        </div>
      </div>

      <template #footer>
        <BaseButton @click="closeViewModal" variant="outline">
          Close
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Delete Confirmation Modal -->
    <BaseModal
      v-model="showDeleteModal"
      title="Delete Payment"
      size="sm"
    >
      <p class="text-gray-600 dark:text-gray-400">
        Are you sure you want to delete this payment? The invoice balance will be restored.
import {
  BaseButton,
  BaseCard,
  BaseInput,
  BaseTable,
  BaseBadge,
  BaseModal,
  SkeletonTable,
  EmptyState,
} from '../components/ui';
      </p>

      <template #footer>
        <BaseButton @click="showDeleteModal = false" variant="outline">
          Cancel
        </BaseButton>
        <BaseButton @click="deletePayment" variant="danger">
          Delete
        </BaseButton>
      </template>
    </BaseModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import {
  BaseButton,
  BaseCard,
  BaseBadge,
  BaseModal,
  BaseInput,
  BaseTable,
  TableHeader,
  TableCell,
  TableRow,
  EmptyState,
  SkeletonTable
} from '../components/ui';

const router = useRouter();
const payments = ref([]);
const customers = ref([]);
const unpaidInvoices = ref([]);
const selectedInvoice = ref(null);
const loading = ref(false);
const showModal = ref(false);
const showViewModal = ref(false);
const showDeleteModal = ref(false);
const viewData = ref(null);
const amountError = ref('');
const paymentToDelete = ref(null);


const tableColumns = [
  { key: 'payment_date', label: 'Payment Date' },
  { key: 'invoice', label: 'Invoice #' },
  { key: 'customer', label: 'Customer' },
  { key: 'amount', label: 'Amount' },
  { key: 'payment_method', label: 'Method' },
  { key: 'reference', label: 'Reference' },
  { key: 'actions', label: 'Actions' },
];
const filters = ref({
  customer_id: '',
  payment_method: '',
  from_date: '',
  to_date: '',
});

const pagination = ref({
  current_page: 1,
  per_page: 25,
  total: 0,
});

const form = ref({
  invoice_id: '',
  payment_date: new Date().toISOString().split('T')[0],
  amount: 0,
  payment_method: '',
  reference_number: '',
  notes: '',
});

const validateAmount = () => {
  amountError.value = '';
  if (!selectedInvoice.value) return;

  if (form.value.amount > selectedInvoice.value.balance) {
    amountError.value = `Amount cannot exceed invoice balance of ₱${Number(selectedInvoice.value.balance).toFixed(2)}`;
  } else if (form.value.amount <= 0) {
    amountError.value = 'Amount must be greater than zero';
  }
};

const loadInvoiceDetails = async () => {
  if (!form.value.invoice_id) {
    selectedInvoice.value = null;
    return;
  }

  try {
    const response = await axios.get(`/api/invoices/${form.value.invoice_id}`);
    selectedInvoice.value = response.data.data;
    
    // Set amount to full balance by default
    form.value.amount = selectedInvoice.value.balance;
    validateAmount();
  } catch (error) {
    console.error('Error loading invoice:', error);
    alert('Failed to load invoice details');
  }
};

const fetchPayments = async () => {
  loading.value = true;
  try {
    const params = {
      page: pagination.value.current_page,
      per_page: pagination.value.per_page,
      ...filters.value,
    };
    const response = await axios.get('/api/payments', { params });
    payments.value = response.data.data;
    if (response.data.meta) {
      pagination.value = response.data.meta;
    }
  } catch (error) {
    console.error('Error fetching payments:', error);
    alert(error.response?.data?.message || 'Failed to fetch payments');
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

const fetchUnpaidInvoices = async () => {
  try {
    const response = await axios.get('/api/invoices', {
      params: { status: 'unpaid,partial', per_page: 1000 }
    });
    const data = response.data.data;
    unpaidInvoices.value = Array.isArray(data) ? data : data.data || [];
  } catch (error) {
    console.error('Error fetching unpaid invoices:', error);
  }
};

const openCreateModal = () => {
  form.value = {
    invoice_id: '',
    payment_date: new Date().toISOString().split('T')[0],
    amount: 0,
    payment_method: '',
    reference_number: '',
    notes: '',
  };
  selectedInvoice.value = null;
  amountError.value = '';
  showModal.value = true;
  fetchUnpaidInvoices(); // Load fresh unpaid invoices
};

const viewPayment = async (payment) => {
  try {
    const response = await axios.get(`/api/payments/${payment.id}`);
    viewData.value = response.data.data;
    showViewModal.value = true;
  } catch (error) {
    console.error('Error fetching payment:', error);
    alert('Failed to load payment');
  }
};

const savePayment = async () => {
  if (amountError.value) {
    alert(amountError.value);
    return;
  }

  try confirmDelete = (id) => {
  paymentToDelete.value = id;
  showDeleteModal.value = true;
};

const deletePayment = async () => {
  try {
    await axios.delete(`/api/payments/${paymentToDelete.value}`);
    alert('Payment deleted successfully! Invoice balance restored.');
    showDeleteModal.value = false;
    paymentToDelete.value = null;
    fetchPayments();
  } catch (error) {
    console.error('Error deleting payment:', error);
    alert(error.response?.data?.message || 'Failed to delete payment');
  }
};

const getPaymentMethodVariant = (method) => {
  const variants = {
    cash: 'success',
    check: 'warning',
    bank_transfer: 'info',
  };
  return variants[method] || 'default';

const deletePayment = async (id) => {
  if (!confirm('Are you sure you want to delete this payment? Invoice balance will be restored.')) return;
  
  try {
    await axios.delete(`/api/payments/${id}`);
    alert('Payment deleted successfully! Invoice balance restored.');
    fetchPayments();
  } catch (error) {
    console.error('Error deleting payment:', error);
    alert(error.response?.data?.message || 'Failed to delete payment');
  }
};

const closeModal = () => {
  showModal.value = false;
  selectedInvoice.value = null;
  amountError.value = '';
};

const closeViewModal = () => {
  showViewModal.value = false;
  viewData.value = null;
};

const changePage = (page) => {
  pagination.value.current_page = page;
  fetchPayments();
};

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

onMounted(() => {
  fetchPayments();
  fetchCustomers();
});
</script>
