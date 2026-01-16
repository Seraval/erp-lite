<template>
  <div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div v-for="stat in stats" :key="stat.label" class="bg-white rounded-lg shadow-sm p-5 border border-gray-200 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <p class="text-xs font-medium text-gray-500 uppercase">{{ stat.label }}</p>
            <h3 class="text-2xl font-semibold mt-1 text-gray-900">{{ stat.value }}</h3>
            <p :class="['text-xs mt-2 font-medium', stat.trendColor]">
              <i :class="stat.icon"></i>
              {{ stat.trend }}
            </p>
          </div>
          <div :class="['h-12 w-12 rounded-lg flex items-center justify-center', stat.bgColor]">
            <i :class="['text-lg', stat.iconClass, stat.iconColor]"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Recent Invoices -->
      <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900">Recent Invoices</h2>
            <router-link to="/invoices" class="text-sm text-blue-600 font-medium hover:text-blue-700">
              View All →
            </router-link>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Invoice</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              <tr v-if="loading" class="text-center">
                <td colspan="4" class="px-6 py-12">
                  <i class="fas fa-spinner fa-spin text-2xl text-gray-400"></i>
                </td>
              </tr>
              <tr v-else-if="!invoices.length">
                <td colspan="4" class="px-6 py-12 text-center text-gray-500">No invoices yet</td>
              </tr>
              <tr v-else v-for="invoice in invoices" :key="invoice.id" class="hover:bg-gray-50">
                <td class="px-6 py-4">
                  <div class="text-sm font-medium">{{ invoice.invoice_number }}</div>
                  <div class="text-xs text-gray-500">{{ formatDate(invoice.invoice_date) }}</div>
                </td>
                <td class="px-6 py-4 text-sm">{{ invoice.customer?.name || 'N/A' }}</td>
                <td class="px-6 py-4 text-sm font-semibold">₱{{ formatNumber(invoice.total) }}</td>
                <td class="px-6 py-4">
                  <span :class="['px-3 py-1 text-xs font-semibold rounded-full', getStatusClass(invoice.status)]">
                    {{ invoice.status || 'unpaid' }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Notifications -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Notifications</h2>
        </div>
        <div class="divide-y divide-gray-200">
          <div class="p-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Today</p>
            <div class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-md transition-colors">
              <div class="h-10 w-10 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check text-teal-600"></i>
              </div>
              <div>
                <p class="text-sm font-medium">Dashboard loaded</p>
                <p class="text-xs text-gray-500">System is ready</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const loading = ref(true);
const stats = ref([
  { label: 'Invoices', value: '0', trend: '0 this month', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-blue-100', iconClass: 'fas fa-shopping-cart', iconColor: 'text-blue-600' },
  { label: 'Revenue', value: '₱0', trend: '+0%', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-orange-100', iconClass: 'fas fa-dollar-sign', iconColor: 'text-orange-600' },
  { label: 'Customers', value: '0', trend: '0 new', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-cyan-100', iconClass: 'fas fa-users', iconColor: 'text-cyan-600' },
  { label: 'Deliveries', value: '0', trend: '0 pending', trendColor: 'text-blue-600', icon: 'fas fa-clock', bgColor: 'bg-purple-100', iconClass: 'fas fa-truck', iconColor: 'text-purple-600' },
]);

const invoices = ref([]);

const loadDashboard = async () => {
  try {
    const [invRes, custRes, delivRes] = await Promise.all([
      axios.get('/api/invoices'),
      axios.get('/api/customers'),
      axios.get('/api/supplier-deliveries')
    ]);

    stats.value[0].value = invRes.data.data.total?.toString() || '0';
    stats.value[2].value = custRes.data.data.total?.toString() || '0';
    stats.value[3].value = delivRes.data.data.total?.toString() || '0';

    const pending = delivRes.data.data.data?.filter(d => d.status === 'pending').length || 0;
    stats.value[3].trend = `${pending} pending`;

    const revenue = invRes.data.data.data?.reduce((s, i) => s + parseFloat(i.total || 0), 0) || 0;
    stats.value[1].value = `₱${formatNumber(revenue)}`;

    invoices.value = (invRes.data.data.data || []).slice(0, 5);
  } catch (error) {
    console.error('Failed to load dashboard:', error);
  } finally {
    loading.value = false;
  }
};

const formatNumber = (num) => {
  return parseFloat(num || 0).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const getStatusClass = (status) => {
  const classes = {
    paid: 'bg-green-100 text-green-800',
    partial: 'bg-yellow-100 text-yellow-800',
    unpaid: 'bg-red-100 text-red-800'
  };
  return classes[status] || classes.unpaid;
};

onMounted(() => {
  loadDashboard();
});
</script>

<style scoped>
.stat-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
}
</style>
