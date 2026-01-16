<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports & Analytics</h1>
    </div>

    <!-- Report Tabs -->
    <BaseCard>
      <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
        <nav class="flex space-x-8 px-6" aria-label="Reports">
          <button
            v-for="tab in reportTabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            :class="[
              activeTab === tab.id
                ? 'border-blue-600 text-blue-600 font-semibold'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
              'whitespace-nowrap py-4 px-1 border-b-2 font-medium transition-all'
            ]"
          >
            {{ tab.name }}
          </button>
        </nav>
      </div>

      <div class="p-6">
        <!-- Customer Statement Report -->
        <div v-if="activeTab === 'customer-statement'">
          <h2 class="text-lg font-bold text-gray-900 mb-6">Customer Statement of Account</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <BaseInput
              v-model="statementFilters.customer_id"
              type="select"
              :options="customers.map(c => ({ value: c.id, label: c.name }))"
              placeholder="Select Customer"
            />
            <BaseInput
              v-model="statementFilters.from_date"
              type="date"
            />
            <BaseInput
              v-model="statementFilters.to_date"
              type="date"
            />
          </div>
          <BaseButton @click="generateCustomerStatement" :disabled="!statementFilters.customer_id">
            Generate Statement
          </BaseButton>

          <BaseCard v-if="customerStatement" class="mt-6">
            <div class="bg-gradient-to-r from-gray-50 to-white px-6 py-5 border-b border-gray-200">
              <h3 class="font-semibold">Statement Summary</h3>
              <div class="grid grid-cols-3 gap-4 mt-2 text-sm">
                <div>
                  <span class="text-gray-600">Opening Balance:</span>
                  <span class="ml-2 font-medium">${{ customerStatement.opening_balance?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Closing Balance:</span>
                  <span class="ml-2 font-medium">${{ customerStatement.closing_balance?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Period:</span>
                  <span class="ml-2 font-medium">{{ statementFilters.from_date }} to {{ statementFilters.to_date }}</span>
                </div>
              </div>
            </div>
            <BaseTable
              :columns="[
                { key: 'date', label: 'Date' },
                { key: 'type', label: 'Type' },
                { key: 'reference', label: 'Reference' },
                { key: 'debit', label: 'Debit', align: 'right' },
                { key: 'credit', label: 'Credit', align: 'right' },
                { key: 'balance', label: 'Balance', align: 'right' }
              ]"
              :data="customerStatement.transactions"
            >
              <template #type="{ row }">
                <BaseBadge :variant="row.type === 'invoice' ? 'info' : 'success'">
                  {{ row.type }}
                </BaseBadge>
              </template>
              <template #debit="{ row }">
                {{ row.debit > 0 ? '$' + row.debit.toFixed(2) : '-' }}
              </template>
              <template #credit="{ row }">
                {{ row.credit > 0 ? '$' + row.credit.toFixed(2) : '-' }}
              </template>
              <template #balance="{ row }">
                ${{ row.balance.toFixed(2) }}
              </template>
            </BaseTable>
          </BaseCard>
        </div>

        <!-- Monthly Collections Report -->
        <div v-if="activeTab === 'monthly-collections'">
          <h2 class="text-lg font-semibold mb-4">Monthly Collection Report</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <BaseInput
              v-model="monthlyFilters.customer_id"
              type="select"
              :options="customers.map(c => ({ value: c.id, label: c.name }))"
              placeholder="Select Customer"
            />
            <BaseInput
              v-model="monthlyFilters.month"
              type="select"
              :options="months.map(m => ({ value: m.value, label: m.label }))"
              placeholder="Select Month"
            />
            <BaseInput
              v-model="monthlyFilters.year"
              type="number"
              placeholder="Year"
              min="2000"
              max="2100"
            />
          </div>
          <BaseButton @click="generateMonthlyCollections" :disabled="!monthlyFilters.customer_id || !monthlyFilters.month || !monthlyFilters.year">
            Generate Report
          </BaseButton>

          <div v-if="monthlyCollections" class="mt-6">
            <BaseCard class="mb-4">
              <div class="grid grid-cols-4 gap-4 text-sm">
                <div>
                  <span class="text-gray-600">Total Invoiced:</span>
                  <span class="ml-2 font-bold text-blue-600">${{ Number(monthlyCollections.total_invoiced || 0).toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Quoted:</span>
                  <span class="ml-2 font-bold text-purple-600">${{ Number(monthlyCollections.total_quoted || 0).toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Invoiced & Quoted:</span>
                  <span class="ml-2 font-bold text-indigo-600">${{ Number(monthlyCollections.total_invoiced_and_quoted || 0).toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Collected:</span>
                  <span class="ml-2 font-bold text-green-600">${{ Number(monthlyCollections.total_collected || 0).toFixed(2) }}</span>
                </div>
              </div>
            </BaseCard>

            <BaseTable
              :columns="[
                { key: 'date', label: 'Date' },
                { key: 'type', label: 'Type' },
                { key: 'reference', label: 'Reference' },
                { key: 'total', label: 'Total', align: 'right' }
              ]"
              :data="monthlyCollections.items"
            >
              <template #type="{ row }">
                <BaseBadge :variant="row.type === 'invoice' ? 'info' : 'warning'">
                  {{ row.type }}
                </BaseBadge>
              </template>
              <template #reference="{ row }">
                <span class="font-medium">{{ row.reference }}</span>
              </template>
              <template #total="{ row }">
                <span class="font-medium">${{ Number(row.total).toFixed(2) }}</span>
              </template>
            </BaseTable>
          </div>
        </div>

        <!-- Outstanding Receivables -->
        <div v-if="activeTab === 'outstanding-receivables'">
          <h2 class="text-lg font-semibold mb-4">Outstanding Receivables</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <BaseInput
              v-model="receivablesFilters.customer_id"
              type="select"
              :options="[{ value: '', label: 'All Customers' }, ...customers.map(c => ({ value: c.id, label: c.name }))]"
            />
            <BaseButton @click="loadOutstandingReceivables">
              Load Report
            </BaseButton>
          </div>

          <BaseCard v-if="outstandingReceivables">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span class="text-gray-600">Total Outstanding:</span>
                  <span class="ml-2 font-bold text-red-600">${{ receivablesMeta.total_outstanding?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Invoices:</span>
                  <span class="ml-2 font-bold">{{ receivablesMeta.total_invoices }}</span>
                </div>
              </div>
            </div>
            <BaseTable
              :columns="[
                { key: 'customer', label: 'Customer' },
                { key: 'invoice_number', label: 'Invoice #' },
                { key: 'invoice_date', label: 'Invoice Date' },
                { key: 'due_date', label: 'Due Date' },
                { key: 'total', label: 'Total', align: 'right' },
                { key: 'paid', label: 'Paid', align: 'right' },
                { key: 'balance', label: 'Balance', align: 'right' },
                { key: 'days_overdue', label: 'Days Overdue', align: 'right' }
              ]"
              :data="outstandingReceivables"
            >
              <template #customer="{ row }">
                {{ row.customer.name }}
              </template>
              <template #invoice_number="{ row }">
                <span class="font-medium">{{ row.invoice_number }}</span>
              </template>
              <template #total="{ row }">
                ${{ row.total.toFixed(2) }}
              </template>
              <template #paid="{ row }">
                ${{ row.paid.toFixed(2) }}
              </template>
              <template #balance="{ row }">
                <span class="font-bold text-red-600">${{ row.balance.toFixed(2) }}</span>
              </template>
              <template #days_overdue="{ row }">
                <span :class="row.days_overdue > 0 ? 'text-red-600 font-semibold' : 'text-gray-500'">
                  {{ row.days_overdue > 0 ? row.days_overdue + ' days' : '-' }}
                </span>
              </template>
            </BaseTable>
          </BaseCard>
        </div>

        <!-- Aging Report -->
        <div v-if="activeTab === 'aging-report'">
          <h2 class="text-lg font-semibold mb-4">Aging Report (30/60/90 Days)</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <BaseInput
              v-model="agingFilters.customer_id"
              type="select"
              :options="[{ value: '', label: 'All Customers' }, ...customers.map(c => ({ value: c.id, label: c.name }))]"
            />
            <BaseInput
              v-model="agingFilters.as_of_date"
              type="date"
            />
            <BaseButton @click="loadAgingReport">
              Generate Report
            </BaseButton>
          </div>

          <div v-if="agingReport" class="space-y-4">
            <BaseCard>
              <div class="grid grid-cols-6 gap-4 text-sm">
                <div>
                  <span class="text-gray-600 block">Total Outstanding</span>
                  <span class="font-bold text-lg text-red-600">${{ agingMeta.total_outstanding?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600 block">Current</span>
                  <span class="font-bold text-lg text-green-600">${{ agingMeta.total_current?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600 block">1-30 Days</span>
                  <span class="font-bold text-lg text-yellow-600">${{ agingMeta.total_1_30?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600 block">31-60 Days</span>
                  <span class="font-bold text-lg text-orange-600">${{ agingMeta.total_31_60?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600 block">61-90 Days</span>
                  <span class="font-bold text-lg text-red-500">${{ agingMeta.total_61_90?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600 block">Over 90 Days</span>
                  <span class="font-bold text-lg text-red-800">${{ agingMeta.total_over_90?.toFixed(2) }}</span>
                </div>
              </div>
            </BaseCard>

            <BaseTable
              :columns="[
                { key: 'customer', label: 'Customer' },
                { key: 'current', label: 'Current', align: 'right' },
                { key: 'days_1_30', label: '1-30 Days', align: 'right' },
                { key: 'days_31_60', label: '31-60 Days', align: 'right' },
                { key: 'days_61_90', label: '61-90 Days', align: 'right' },
                { key: 'days_over_90', label: 'Over 90 Days', align: 'right' },
                { key: 'total_outstanding', label: 'Total', align: 'right' }
              ]"
              :data="agingReport"
            >
              <template #customer="{ row }">
                <span class="font-medium">{{ row.customer.name }}</span>
              </template>
              <template #current="{ row }">
                <span class="text-green-600">${{ row.current.toFixed(2) }}</span>
              </template>
              <template #days_1_30="{ row }">
                <span class="text-yellow-600">${{ row.days_1_30.toFixed(2) }}</span>
              </template>
              <template #days_31_60="{ row }">
                <span class="text-orange-600">${{ row.days_31_60.toFixed(2) }}</span>
              </template>
              <template #days_61_90="{ row }">
                <span class="text-red-500">${{ row.days_61_90.toFixed(2) }}</span>
              </template>
              <template #days_over_90="{ row }">
                <span class="text-red-800 font-semibold">${{ row.days_over_90.toFixed(2) }}</span>
              </template>
              <template #total_outstanding="{ row }">
                <span class="font-bold">${{ row.total_outstanding.toFixed(2) }}</span>
              </template>
            </BaseTable>
          </div>
        </div>

        <!-- Sales Per Product -->
        <div v-if="activeTab === 'sales-per-product'">
          <h2 class="text-lg font-semibold mb-4">Sales Per Product</h2>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
            <BaseInput
              v-model="productSalesFilters.from_date"
              type="date"
            />
            <BaseInput
              v-model="productSalesFilters.to_date"
              type="date"
            />
            <BaseInput
              v-model="productSalesFilters.warehouse_id"
              type="select"
              :options="[{ value: '', label: 'All Warehouses' }, ...warehouses.map(w => ({ value: w.id, label: w.name }))]"
            />
            <BaseButton @click="loadSalesPerProduct">
              Load Report
            </BaseButton>
          </div>

          <BaseCard v-if="salesPerProduct">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span class="text-gray-600">Total Sales:</span>
                  <span class="ml-2 font-bold text-green-600">${{ productSalesMeta.total_sales?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Quantity Sold:</span>
                  <span class="ml-2 font-bold">{{ productSalesMeta.total_quantity }}</span>
                </div>
              </div>
            </div>
            <BaseTable
              :columns="[
                { key: 'product', label: 'Product' },
                { key: 'sku', label: 'SKU' },
                { key: 'total_quantity', label: 'Quantity Sold', align: 'right' },
                { key: 'total_sales', label: 'Total Sales', align: 'right' },
                { key: 'avg_price', label: 'Avg Price', align: 'right' },
                { key: 'invoice_count', label: '# Invoices', align: 'right' }
              ]"
              :data="salesPerProduct"
            >
              <template #product="{ row }">
                <span class="font-medium">{{ row.product.name }}</span>
              </template>
              <template #sku="{ row }">
                <span class="text-gray-500">{{ row.product.sku }}</span>
              </template>
              <template #total_sales="{ row }">
                <span class="font-bold text-green-600">${{ row.total_sales.toFixed(2) }}</span>
              </template>
              <template #avg_price="{ row }">
                ${{ row.avg_price.toFixed(2) }}
              </template>
            </BaseTable>
          </BaseCard>
        </div>

        <!-- Sales Per Customer -->
        <div v-if="activeTab === 'sales-per-customer'">
          <h2 class="text-lg font-semibold mb-4">Sales Per Customer</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <BaseInput
              v-model="customerSalesFilters.from_date"
              type="date"
            />
            <BaseInput
              v-model="customerSalesFilters.to_date"
              type="date"
            />
            <BaseButton @click="loadSalesPerCustomer">
              Load Report
            </BaseButton>
          </div>

          <BaseCard v-if="salesPerCustomer">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span class="text-gray-600">Total Sales:</span>
                  <span class="ml-2 font-bold text-green-600">${{ customerSalesMeta.total_sales?.toFixed(2) }}</span>
                </div>
                <div>
                  <span class="text-gray-600">Total Invoices:</span>
                  <span class="ml-2 font-bold">{{ customerSalesMeta.total_invoices }}</span>
                </div>
              </div>
            </div>
            <BaseTable
              :columns="[
                { key: 'customer', label: 'Customer' },
                { key: 'invoice_count', label: '# Invoices', align: 'right' },
                { key: 'total_sales', label: 'Total Sales', align: 'right' },
                { key: 'total_outstanding', label: 'Outstanding', align: 'right' },
                { key: 'avg_invoice_amount', label: 'Avg Invoice', align: 'right' }
              ]"
              :data="salesPerCustomer"
            >
              <template #customer="{ row }">
                <span class="font-medium">{{ row.customer.name }}</span>
              </template>
              <template #total_sales="{ row }">
                <span class="font-bold text-green-600">${{ row.total_sales.toFixed(2) }}</span>
              </template>
              <template #total_outstanding="{ row }">
                <span class="text-red-600">${{ row.total_outstanding.toFixed(2) }}</span>
              </template>
              <template #avg_invoice_amount="{ row }">
                ${{ row.avg_invoice_amount.toFixed(2) }}
              </template>
            </BaseTable>
          </BaseCard>
        </div>
      </div>
    </BaseCard>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { BaseCard, BaseInput, BaseButton, BaseTable, BaseBadge } from '../components/ui';

const activeTab = ref('customer-statement');
const customers = ref([]);
const warehouses = ref([]);

const reportTabs = [
  { id: 'customer-statement', name: 'Customer Statement' },
  { id: 'monthly-collections', name: 'Monthly Collections' },
  { id: 'outstanding-receivables', name: 'Outstanding Receivables' },
  { id: 'aging-report', name: 'Aging Report' },
  { id: 'sales-per-product', name: 'Sales Per Product' },
  { id: 'sales-per-customer', name: 'Sales Per Customer' },
];

const months = [
  { value: 1, label: 'January' },
  { value: 2, label: 'February' },
  { value: 3, label: 'March' },
  { value: 4, label: 'April' },
  { value: 5, label: 'May' },
  { value: 6, label: 'June' },
  { value: 7, label: 'July' },
  { value: 8, label: 'August' },
  { value: 9, label: 'September' },
  { value: 10, label: 'October' },
  { value: 11, label: 'November' },
  { value: 12, label: 'December' },
];

// Customer Statement
const statementFilters = ref({ customer_id: '', from_date: '', to_date: '' });
const customerStatement = ref(null);

// Monthly Collections
const monthlyFilters = ref({ customer_id: '', month: new Date().getMonth() + 1, year: new Date().getFullYear() });
const monthlyCollections = ref(null);

// Outstanding Receivables
const receivablesFilters = ref({ customer_id: '' });
const outstandingReceivables = ref(null);
const receivablesMeta = ref({});

// Aging Report
const agingFilters = ref({ customer_id: '', as_of_date: new Date().toISOString().split('T')[0] });
const agingReport = ref(null);
const agingMeta = ref({});

// Sales Per Product
const productSalesFilters = ref({ from_date: '', to_date: '', warehouse_id: '' });
const salesPerProduct = ref(null);
const productSalesMeta = ref({});

// Sales Per Customer
const customerSalesFilters = ref({ from_date: '', to_date: '' });
const salesPerCustomer = ref(null);
const customerSalesMeta = ref({});

onMounted(() => {
  fetchCustomers();
  fetchWarehouses();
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

const generateCustomerStatement = async () => {
  try {
    const params = new URLSearchParams();
    if (statementFilters.value.from_date) params.append('from_date', statementFilters.value.from_date);
    if (statementFilters.value.to_date) params.append('to_date', statementFilters.value.to_date);
    
    const response = await axios.get(`/api/reports/customer-statement/${statementFilters.value.customer_id}?${params}`);
    customerStatement.value = response.data.data;
  } catch (error) {
    console.error('Error generating customer statement:', error);
    alert('Error generating statement. Please try again.');
  }
};

const generateMonthlyCollections = async () => {
  try {
    const params = new URLSearchParams({
      month: monthlyFilters.value.month,
      year: monthlyFilters.value.year,
    });
    
    const response = await axios.get(`/api/reports/monthly-collections/${monthlyFilters.value.customer_id}?${params}`);
    monthlyCollections.value = response.data.data;
  } catch (error) {
    console.error('Error generating monthly collections:', error);
    alert('Error generating report. Please try again.');
  }
};

const loadOutstandingReceivables = async () => {
  try {
    const params = new URLSearchParams();
    if (receivablesFilters.value.customer_id) params.append('customer_id', receivablesFilters.value.customer_id);
    
    const response = await axios.get(`/api/reports/outstanding-receivables?${params}`);
    outstandingReceivables.value = response.data.data;
    receivablesMeta.value = response.data.meta;
  } catch (error) {
    console.error('Error loading outstanding receivables:', error);
    alert('Error loading report. Please try again.');
  }
};

const loadAgingReport = async () => {
  try {
    const params = new URLSearchParams();
    if (agingFilters.value.as_of_date) params.append('as_of_date', agingFilters.value.as_of_date);
    if (agingFilters.value.customer_id) params.append('customer_id', agingFilters.value.customer_id);
    
    const response = await axios.get(`/api/reports/aging?${params}`);
    agingReport.value = response.data.data;
    agingMeta.value = response.data.meta;
  } catch (error) {
    console.error('Error loading aging report:', error);
    alert('Error loading report. Please try again.');
  }
};

const loadSalesPerProduct = async () => {
  try {
    const params = new URLSearchParams();
    if (productSalesFilters.value.from_date) params.append('from_date', productSalesFilters.value.from_date);
    if (productSalesFilters.value.to_date) params.append('to_date', productSalesFilters.value.to_date);
    if (productSalesFilters.value.warehouse_id) params.append('warehouse_id', productSalesFilters.value.warehouse_id);
    
    const response = await axios.get(`/api/reports/sales-per-product?${params}`);
    salesPerProduct.value = response.data.data;
    productSalesMeta.value = response.data.meta;
  } catch (error) {
    console.error('Error loading sales per product:', error);
    alert('Error loading report. Please try again.');
  }
};

const loadSalesPerCustomer = async () => {
  try {
    const params = new URLSearchParams();
    if (customerSalesFilters.value.from_date) params.append('from_date', customerSalesFilters.value.from_date);
    if (customerSalesFilters.value.to_date) params.append('to_date', customerSalesFilters.value.to_date);
    
    const response = await axios.get(`/api/reports/sales-per-customer?${params}`);
    salesPerCustomer.value = response.data.data;
    customerSalesMeta.value = response.data.meta;
  } catch (error) {
    console.error('Error loading sales per customer:', error);
    alert('Error loading report. Please try again.');
  }
};
</script>
