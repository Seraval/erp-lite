<template>
  <div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <BaseButton @click="router.push('/payments')" variant="secondary" size="sm" class="!p-2.5" title="Back to payments">
          <i class="fas fa-arrow-left text-xl"></i>
        </BaseButton>
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Record Payment</h1>
          <p class="text-gray-600 dark:text-gray-400 mt-1">Record a customer payment for an invoice</p>
        </div>
      </div>
      <BaseButton @click="router.push('/payments')" variant="secondary">
        Cancel
      </BaseButton>
    </div>

    <!-- Form -->
    <form @submit.prevent="savePayment" class="space-y-6">
      <!-- Invoice Selection Card -->
      <BaseCard title="Select Invoice">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Search and Select Invoice*</label>
            <select v-model="form.invoice_id" @change="loadInvoiceDetails" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 text-base">
              <option value="">Select an invoice to pay</option>
              <option v-for="invoice in unpaidInvoices" :key="invoice.id" :value="invoice.id">
                {{ invoice.invoice_number }} - {{ invoice.customer?.name }} (Balance: ₱{{ Number(invoice.balance).toFixed(2) }})
              </option>
            </select>
          </div>

          <!-- Invoice Details (shown after selection) -->
          <div v-if="selectedInvoice" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="font-semibold text-blue-900 mb-3">Invoice Details</h4>
            <div class="grid grid-cols-2 gap-3 text-sm">
              <div>
                <span class="text-blue-700">Customer:</span>
                <span class="ml-2 font-medium text-blue-900">{{ selectedInvoice.customer?.name }}</span>
              </div>
              <div>
                <span class="text-blue-700">Invoice Date:</span>
                <span class="ml-2 font-medium text-blue-900">{{ formatDate(selectedInvoice.invoice_date) }}</span>
              </div>
              <div>
                <span class="text-blue-700">Total Amount:</span>
                <span class="ml-2 font-medium text-blue-900">₱{{ Number(selectedInvoice.total).toFixed(2) }}</span>
              </div>
              <div>
                <span class="text-blue-700">Paid Amount:</span>
                <span class="ml-2 font-medium text-blue-900">₱{{ Number(selectedInvoice.paid_amount || 0).toFixed(2) }}</span>
              </div>
              <div class="col-span-2">
                <span class="text-blue-700">Outstanding Balance:</span>
                <span class="ml-2 font-bold text-lg text-blue-900">₱{{ Number(selectedInvoice.balance).toFixed(2) }}</span>
              </div>
            </div>
          </div>
        </div>
      </BaseCard>

      <!-- Payment Information Card -->
      <BaseCard title="Payment Information">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Amount*</label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">₱</span>
              <BaseInput 
                v-model.number="form.amount" 
                type="number" 
                step="0.01" 
                min="0.01" 
                :max="selectedInvoice?.balance" 
                required 
                class="!pl-8"
                placeholder="0.00"
              />
            </div>
            <p v-if="selectedInvoice" class="text-xs text-gray-500 mt-1">
              Maximum: ₱{{ Number(selectedInvoice.balance).toFixed(2) }}
            </p>
          </div>

          <div>
            <BaseInput v-model="form.payment_date" label="Payment Date*" type="date" required />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method*</label>
            <select v-model="form.payment_method" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
              <option value="">Select Method</option>
              <option value="cash">Cash</option>
              <option value="check">Check</option>
              <option value="bank_transfer">Bank Transfer</option>
              <option value="credit_card">Credit Card</option>
            </select>
          </div>

          <div>
            <BaseInput v-model="form.reference_number" label="Reference Number" type="text" placeholder="Check #, Transaction ID, etc." />
          </div>

          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea v-model="form.notes" rows="3" placeholder="Additional payment notes..." class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
          </div>
        </div>
      </BaseCard>

      <!-- Payment Summary -->
      <BaseCard v-if="selectedInvoice && form.amount > 0" title="Payment Summary">
        <div class="space-y-2 max-w-md">
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Current Balance:</span>
            <span class="font-medium">₱{{ Number(selectedInvoice.balance).toFixed(2) }}</span>
          </div>
          <div class="flex justify-between text-sm">
            <span class="text-gray-600">Payment Amount:</span>
            <span class="font-medium text-blue-600">- ₱{{ Number(form.amount).toFixed(2) }}</span>
          </div>
          <div class="border-t border-gray-200 pt-2 flex justify-between">
            <span class="font-semibold text-gray-900">New Balance:</span>
            <span :class="[
              'font-bold text-lg',
              (selectedInvoice.balance - form.amount) === 0 ? 'text-green-600' : 'text-orange-600'
            ]">
              ₱{{ Number(Math.max(0, selectedInvoice.balance - form.amount)).toFixed(2) }}
            </span>
          </div>
          <div v-if="(selectedInvoice.balance - form.amount) === 0" class="flex items-center gap-2">
            <BaseBadge variant="success" class="w-full justify-center">
              <i class="fas fa-check-circle mr-2"></i>
              This payment will fully settle the invoice
            </BaseBadge>
          </div>
          <div v-else-if="form.amount < selectedInvoice.balance" class="flex items-center gap-2">
            <BaseBadge variant="warning" class="w-full justify-center">
              <i class="fas fa-info-circle mr-2"></i>
              This is a partial payment
            </BaseBadge>
          </div>
        </div>
      </BaseCard>

      <!-- Actions -->
      <div class="flex justify-end gap-3 pb-6">
        <BaseButton type="button" @click="router.push('/payments')" variant="secondary">
          Cancel
        </BaseButton>
        <BaseButton type="submit" :disabled="saving || !form.invoice_id || !form.amount" variant="primary" :loading="saving">
          <i class="fas fa-check" v-if="!saving"></i>
          {{ saving ? 'Recording Payment...' : 'Record Payment' }}
        </BaseButton>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import BaseButton from '../components/ui/BaseButton.vue';
import BaseInput from '../components/ui/BaseInput.vue';
import BaseCard from '../components/ui/BaseCard.vue';
import BaseBadge from '../components/ui/BaseBadge.vue';

const router = useRouter();

const saving = ref(false);
const unpaidInvoices = ref([]);
const selectedInvoice = ref(null);

const form = reactive({
  invoice_id: '',
  amount: 0,
  payment_date: new Date().toISOString().split('T')[0],
  payment_method: '',
  reference_number: '',
  notes: ''
});

onMounted(() => {
  fetchUnpaidInvoices();
});

const fetchUnpaidInvoices = async () => {
  try {
    const response = await axios.get('/api/invoices?status=unpaid,partial');
    unpaidInvoices.value = response.data.data.filter(inv => inv.balance > 0);
  } catch (error) {
    console.error('Error fetching invoices:', error);
  }
};

const loadInvoiceDetails = async () => {
  if (!form.invoice_id) {
    selectedInvoice.value = null;
    form.amount = 0;
    return;
  }

  try {
    const response = await axios.get(`/api/invoices/${form.invoice_id}`);
    selectedInvoice.value = response.data.data;
    form.amount = selectedInvoice.value.balance; // Default to full balance
  } catch (error) {
    console.error('Error loading invoice:', error);
    alert('Failed to load invoice details');
  }
};

const formatDate = (dateString) => {
  if (!dateString) return '';
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
};

const savePayment = async () => {
  if (form.amount > selectedInvoice.value.balance) {
    alert('Payment amount cannot exceed the outstanding balance');
    return;
  }

  if (form.amount <= 0) {
    alert('Payment amount must be greater than zero');
    return;
  }

  saving.value = true;
  try {
    await axios.post('/api/payments', form);
    alert('Payment recorded successfully!');
    router.push('/payments');
  } catch (error) {
    console.error('Error saving payment:', error);
    alert(error.response?.data?.message || 'Failed to record payment');
  } finally {
    saving.value = false;
  }
};
</script>
