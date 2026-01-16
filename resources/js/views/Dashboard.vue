<template>
  <div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <SkeletonCard v-if="loading" v-for="i in 4" :key="i" />
      <BaseCard v-else v-for="stat in stats" :key="stat.label" :hover="true">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ stat.label }}</p>
            <h3 class="text-3xl font-bold mt-2 text-gray-900 dark:text-white">{{ stat.value }}</h3>
            <p :class="['text-sm mt-3 font-medium flex items-center gap-1', stat.trendColor]">
              <i :class="[stat.icon, 'text-xs']"></i>
              <span>{{ stat.trend }}</span>
            </p>
          </div>
          <div :class="['h-14 w-14 rounded-xl flex items-center justify-center', stat.bgColor]">
            <i :class="['text-2xl', stat.iconClass, stat.iconColor]"></i>
          </div>
        </div>
      </BaseCard>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Recent Invoices -->
      <BaseCard class="lg:col-span-2" :padding="'none'">
        <template #header>
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Recent Invoices</h2>
            <router-link to="/invoices" class="text-sm text-blue-600 dark:text-blue-400 font-semibold hover:text-blue-700 dark:hover:text-blue-300 flex items-center gap-1 hover:gap-2 transition-all">
              View All <i class="fas fa-arrow-right text-xs"></i>
            </router-link>
          </div>
        </template>
        
        <SkeletonTable v-if="loading" :rows="5" :columns="4" />
        
        <EmptyState 
          v-else-if="!invoices.length"
          icon="fas fa-file-invoice"
          title="No invoices yet"
          subtitle="Start creating invoices to see them here"
        />
        
        <BaseTable v-else>
          <template #thead>
            <TableHeader>Invoice</TableHeader>
            <TableHeader>Customer</TableHeader>
            <TableHeader>Amount</TableHeader>
            <TableHeader>Status</TableHeader>
          </template>
          
          <TableRow v-for="invoice in invoices" :key="invoice.id">
            <TableCell>
              <div class="text-sm font-bold text-gray-900 dark:text-white">{{ invoice.invoice_number }}</div>
              <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ formatDate(invoice.invoice_date) }}</div>
            </TableCell>
            <TableCell><span class="dark:text-gray-300">{{ invoice.customer?.name || 'N/A' }}</span></TableCell>
            <TableCell><span class="font-bold dark:text-gray-200">₱{{ formatNumber(invoice.total) }}</span></TableCell>
            <TableCell>
              <BaseBadge :variant="getStatusVariant(invoice.status)">
                {{ invoice.status || 'unpaid' }}
              </BaseBadge>
            </TableCell>
          </TableRow>
        </BaseTable>
      </BaseCard>

      <!-- Notifications -->
      <BaseCard :padding="'none'">
        <template #header>
          <h2 class="text-lg font-bold text-gray-900 dark:text-white">Notifications</h2>
        </template>
        
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
          <div class="p-6">
            <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Today</p>
            <div class="flex items-start gap-4 p-4 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent dark:hover:from-gray-700 dark:hover:to-transparent rounded-xl transition-all">
              <div class="h-12 w-12 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                <i class="fas fa-check text-white text-lg"></i>
              </div>
              <div class="flex-1">
                <p class="text-sm font-bold text-gray-900 dark:text-white">Dashboard loaded</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">System is ready</p>
              </div>
            </div>
          </div>
        </div>
      </BaseCard>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import {
  BaseCard,
  BaseBadge,
  BaseTable,
  TableHeader,
  TableCell,
  TableRow,
  EmptyState,
  SkeletonTable,
  SkeletonCard
} from '../components/ui';

const loading = ref(true);
const stats = ref([
  { label: 'Invoices', value: '0', trend: '0 this month', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-blue-100', iconClass: 'fas fa-shopping-cart', iconColor: 'text-blue-600' },
  { label: 'Revenue', value: '₱0', trend: '+0%', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-orange-100', iconClass: 'fas fa-dollar-sign', iconColor: 'text-orange-600' },
  { label: 'Customers', value: '0', trend: '0 new', trendColor: 'text-teal-600', icon: 'fas fa-arrow-up', bgColor: 'bg-cyan-100', iconClass: 'fas fa-users', iconColor: 'text-cyan-600' },
  { label: 'Deliveries', value: '0', trend: '0 pending', trendColor: 'text-blue-600', icon: 'fas fa-clock', bgColor: 'bg-purple-100', iconClass: 'fas fa-truck', iconColor: 'text-purple-600' },
]);

const invoices = ref([]);

const getPaginatedResponse = (response) => {
  const payload = response.data?.data;
  if (Array.isArray(payload)) {
    return { items: payload, meta: response.data?.meta || null };
  }
  if (payload && Array.isArray(payload.data)) {
    return { items: payload.data, meta: payload };
  }
  return { items: [], meta: response.data?.meta || null };
};

const loadDashboard = async () => {
  try {
    const [invRes, custRes, delivRes] = await Promise.all([
      axios.get('/api/invoices'),
      axios.get('/api/customers'),
      axios.get('/api/supplier-deliveries')
    ]);

    const invoicesRes = getPaginatedResponse(invRes);
    const customersRes = getPaginatedResponse(custRes);
    const deliveriesRes = getPaginatedResponse(delivRes);

    stats.value[0].value = (invoicesRes.meta?.total || invoicesRes.items.length || 0).toString();
    stats.value[2].value = (customersRes.meta?.total || customersRes.items.length || 0).toString();
    stats.value[3].value = (deliveriesRes.meta?.total || deliveriesRes.items.length || 0).toString();

    const pending = deliveriesRes.items.filter(d => d.status === 'pending').length || 0;
    stats.value[3].trend = `${pending} pending`;

    const revenue = invoicesRes.items.reduce((s, i) => s + parseFloat(i.total || 0), 0) || 0;
    stats.value[1].value = `₱${formatNumber(revenue)}`;

    invoices.value = invoicesRes.items.slice(0, 5);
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

const getStatusVariant = (status) => {
  const variants = {
    paid: 'success',
    partial: 'warning',
    unpaid: 'danger'
  };
  return variants[status] || 'danger';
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
