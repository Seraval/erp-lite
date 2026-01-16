<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-indigo-50 px-4">
    <div class="max-w-md w-full bg-white p-10 rounded-2xl shadow-xl">
      <div class="text-center mb-8">
        <div class="mx-auto h-16 w-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg">
          <i class="fas fa-cube text-3xl text-white"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-900">ERP-Lite</h2>
        <p class="mt-2 text-sm text-gray-600">Multi-Warehouse Supplier ERP</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-6">
        <div>
          <label class="text-sm font-medium text-gray-700 block mb-2">Email</label>
          <input 
            v-model="form.email" 
            type="email" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
            placeholder="admin@erp-lite.test"
          >
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700 block mb-2">Password</label>
          <input 
            v-model="form.password" 
            type="password" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
            placeholder="••••••••"
          >
        </div>

        <div v-if="error" class="p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
          <p class="text-sm text-red-700">{{ error }}</p>
        </div>

        <button 
          type="submit"
          :disabled="loading"
          class="w-full py-3 px-4 rounded-lg text-white bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 font-medium transition-all disabled:opacity-50"
        >
          <span v-if="!loading">Sign In</span>
          <span v-else><i class="fas fa-spinner fa-spin"></i> Signing in...</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
  email: 'admin@erp-lite.test',
  password: 'password'
});

const loading = ref(false);
const error = ref('');

const handleLogin = async () => {
  loading.value = true;
  error.value = '';

  const result = await authStore.login(form.value.email, form.value.password);

  if (result.success) {
    router.push('/');
  } else {
    error.value = result.message;
  }

  loading.value = false;
};
</script>
