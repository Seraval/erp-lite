<template>
  <div class="min-h-screen flex bg-gray-100 dark:bg-gray-900">
    <!-- Sidebar -->
    <aside 
      :class="[
        'fixed inset-y-0 left-0 z-50 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-sm transform transition-all duration-200',
        sidebarCollapsed ? 'w-20' : 'w-64',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <div class="h-full flex flex-col">
        <!-- Logo -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-700 dark:to-blue-800">
          <div class="flex items-center gap-3">
            <div class="h-10 w-10 bg-white rounded-xl shadow-md flex items-center justify-center">
              <i class="fas fa-cube text-xl text-blue-600"></i>
            </div>
            <span v-if="!sidebarCollapsed" class="text-lg font-bold text-white tracking-tight">ERP-Lite</span>
          </div>
          <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-blue-100 transition-colors">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 px-3">
          <div class="space-y-1">
            <div class="px-3 py-2 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Main</div>
            <router-link 
              to="/" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-home w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Dashboard</span>
            </router-link>
          </div>

          <div class="space-y-1 mt-6">
            <div class="px-3 py-2 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Modules</div>
            <router-link 
              to="/warehouses" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-warehouse w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Warehouses</span>
            </router-link>
            <router-link 
              to="/products" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-box w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Products</span>
            </router-link>
            <router-link 
              to="/suppliers" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-truck w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Suppliers</span>
            </router-link>
            <router-link 
              to="/deliveries" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-dolly w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Deliveries</span>
            </router-link>
            <router-link 
              to="/customers" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-users w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Customers</span>
            </router-link>
            <router-link 
              to="/invoices" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-file-invoice w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Invoices</span>
            </router-link>
            <router-link 
              to="/payments" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-dollar-sign w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Payments</span>
            </router-link>
            <router-link 
              to="/quotations" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-file-alt w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Quotations</span>
            </router-link>
            <router-link 
              to="/reports" 
              class="flex items-center gap-3 px-4 py-2.5 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 [&.router-link-active]:bg-blue-100 dark:[&.router-link-active]:bg-gray-700 [&.router-link-active]:text-blue-700 dark:[&.router-link-active]:text-blue-400 [&.router-link-active]:shadow-sm" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-chart-bar w-5 text-center"></i>
              <span v-if="!sidebarCollapsed">Reports</span>
            </router-link>
          </div>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
          <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white font-semibold shadow-sm ring-2 ring-white dark:ring-gray-700">
              {{ authStore.userInitials }}
            </div>
            <div v-if="!sidebarCollapsed" class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">{{ authStore.userName }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ authStore.userEmail }}</p>
            </div>
            <button @click="handleLogout" class="text-gray-400 dark:text-gray-500 hover:text-red-600 dark:hover:text-red-400 transition-colors p-1.5 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg" title="Logout">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>
      </div>
    </aside>

    <!-- Overlay -->
    <div 
      v-if="sidebarOpen" 
      @click="sidebarOpen = false"
      class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
    ></div>

    <!-- Main Content -->
    <div :class="['flex-1 transition-all duration-200', sidebarCollapsed ? 'lg:ml-20' : 'lg:ml-64']">
      <!-- Header -->
      <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-30">
        <div class="px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-4">
            <button @click="sidebarOpen = true" class="lg:hidden text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
              <i class="fas fa-bars"></i>
            </button>
            <button @click="toggleSidebar" class="hidden lg:inline-flex text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
              <i :class="sidebarCollapsed ? 'fas fa-angle-right' : 'fas fa-angle-left'"></i>
            </button>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">{{ pageTitle }}</h1>
          </div>
          <div class="flex items-center gap-2">
            <!-- Dark Mode Toggle -->
            <ThemeToggle />
            
            <button class="relative p-2.5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all" title="Notifications">
              <i class="fas fa-bell text-lg"></i>
              <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-red-500 rounded-full ring-2 ring-white dark:ring-gray-800"></span>
            </button>
          </div>
        </div>
      </header>

      <!-- Page Content -->
      <main class="p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { ThemeToggle } from '../components/ui';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const sidebarOpen = ref(false);
const sidebarCollapsed = ref(false);

const pageTitle = computed(() => route.name || 'Dashboard');

const closeSidebarMobile = () => {
  if (window.innerWidth < 1024) {
    sidebarOpen.value = false;
  }
};

const toggleSidebar = () => {
  sidebarCollapsed.value = !sidebarCollapsed.value;
};

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};

// Initialize auth
authStore.initAuth();
</script>
