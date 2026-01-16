<template>
  <div class="min-h-screen flex bg-gray-100">
    <!-- Sidebar -->
    <aside 
      :class="[
        'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-200',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <div class="h-full flex flex-col">
        <!-- Logo -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200 bg-blue-600">
          <div class="flex items-center space-x-3">
            <div class="h-9 w-9 bg-white rounded-lg flex items-center justify-center">
              <i class="fas fa-cube text-lg text-blue-600"></i>
            </div>
            <span class="text-lg font-semibold text-white">ERP-Lite</span>
          </div>
          <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-gray-200">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 px-3">
          <div class="space-y-1">
            <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Main</div>
            <router-link 
              to="/" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-home w-4"></i>
              <span>Dashboard</span>
            </router-link>
          </div>

          <div class="space-y-1 mt-6">
            <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Modules</div>
            <router-link 
              to="/warehouses" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-warehouse w-4"></i>
              <span>Warehouses</span>
            </router-link>
            <router-link 
              to="/products" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-box w-4"></i>
              <span>Products</span>
            </router-link>
            <router-link 
              to="/suppliers" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-truck w-4"></i>
              <span>Suppliers</span>
            </router-link>
            <router-link 
              to="/deliveries" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-dolly w-4"></i>
              <span>Deliveries</span>
            </router-link>
            <router-link 
              to="/customers" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-users w-4"></i>
              <span>Customers</span>
            </router-link>
            <router-link 
              to="/invoices" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-file-invoice w-4"></i>
              <span>Invoices</span>
            </router-link>
            <router-link 
              to="/payments" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-dollar-sign w-4"></i>
              <span>Payments</span>
            </router-link>
            <router-link 
              to="/quotations" 
              class="flex items-center gap-3 px-3 py-2 text-gray-700 text-sm rounded-md transition-colors hover:bg-gray-100 [&.router-link-active]:bg-blue-50 [&.router-link-active]:text-blue-600 [&.router-link-active]:font-medium" 
              @click="closeSidebarMobile"
            >
              <i class="fas fa-file-alt w-4"></i>
              <span>Quotations</span>
            </router-link>
          </div>
        </nav>

        <!-- User Profile -->
        <div class="p-4 border-t border-gray-200 bg-gray-50">
          <div class="flex items-center space-x-3">
            <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-medium">
              {{ authStore.userInitials }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900 truncate">{{ authStore.userName }}</p>
              <p class="text-xs text-gray-500 truncate">{{ authStore.userEmail }}</p>
            </div>
            <button @click="handleLogout" class="text-gray-400 hover:text-red-600 transition-colors">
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
    <div class="flex-1 lg:ml-64">
      <!-- Header -->
      <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-4">
            <button @click="sidebarOpen = true" class="lg:hidden text-gray-600 hover:text-gray-900">
              <i class="fas fa-bars"></i>
            </button>
            <h1 class="text-xl font-semibold text-gray-900">{{ pageTitle }}</h1>
          </div>
          <div class="flex items-center gap-2">
            <button class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
              <i class="fas fa-bell"></i>
              <span class="absolute top-1 right-1 h-2 w-2 bg-red-500 rounded-full"></span>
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

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const sidebarOpen = ref(false);

const pageTitle = computed(() => route.name || 'Dashboard');

const closeSidebarMobile = () => {
  if (window.innerWidth < 1024) {
    sidebarOpen.value = false;
  }
};

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};

// Initialize auth
authStore.initAuth();
</script>
