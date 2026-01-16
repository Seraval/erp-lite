<template>
  <div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <BaseButton @click="router.push('/deliveries')" variant="secondary" size="sm" class="!p-2.5" title="Back to deliveries">
          <i class="fas fa-arrow-left text-xl"></i>
        </BaseButton>
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ editMode ? 'Edit Delivery' : 'New Delivery' }}</h1>
          <p class="text-gray-600 dark:text-gray-400 mt-1">{{ editMode ? `Editing ${form.delivery_number}` : 'Record incoming stock delivery' }}</p>
        </div>
      </div>
      <BaseButton @click="router.push('/deliveries')" variant="secondary">
        Cancel
      </BaseButton>
    </div>

    <!-- Form -->
    <form @submit.prevent="saveDelivery" class="space-y-6">
      <!-- Basic Information Card -->
      <BaseCard title="Basic Information">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Supplier*</label>
            <select v-model="form.supplier_id" required :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
              <option value="">Select Supplier</option>
              <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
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
            <BaseInput v-model="form.delivery_date" label="Delivery Date*" type="date" required />
          </div>
          <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea v-model="form.notes" rows="2" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"></textarea>
          </div>
        </div>
      </BaseCard>

      <!-- Delivery Items Card -->
      <BaseCard>
        <template #header>
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Delivery Items</h3>
            <BaseButton type="button" @click="addItem" :disabled="editMode || form.status === 'confirmed'" variant="primary">
              <i class="fas fa-plus"></i>
              Add Item
            </BaseButton>
          </div>
        </template>

        <div class="space-y-3">
          <div v-for="(item, index) in form.items" :key="index" class="flex gap-3 items-start p-4 bg-gray-50 rounded-lg">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-3">
              <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-1">Product*</label>
                <select v-model="item.product_id" @change="loadProductDetails(index)" required :disabled="editMode" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                  <option value="">Select Product</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }} ({{ product.sku }})</option>
                </select>
              </div>
              <div>
                <BaseInput v-model.number="item.quantity" label="Quantity*" type="number" min="1" required :disabled="editMode" size="sm" />
              </div>
              <div>
                <BaseInput v-model.number="item.cost_per_unit" label="Cost per Unit" type="number" step="0.01" min="0" size="sm" />
              </div>
            </div>
            <button v-if="!editMode && form.status !== 'confirmed'" type="button" @click="removeItem(index)" class="mt-7 text-red-600 hover:text-red-800 p-2">
              <i class="fas fa-trash"></i>
            </button>
          </div>

          <div v-if="form.items.length === 0" class="text-center py-8 text-gray-500">
            <i class="fas fa-box-open text-4xl mb-2"></i>
            <p>No items added yet. Click "Add Item" to get started.</p>
          </div>
        </div>
      </BaseCard>

      <!-- Status Information -->
      <BaseCard v-if="editMode" title="Status Information">
        <div class="flex items-center gap-4">
          <span class="text-sm font-medium text-gray-700">Current Status:</span>
          <BaseBadge :variant="form.status === 'confirmed' ? 'success' : 'warning'">
            {{ form.status === 'confirmed' ? 'Confirmed' : 'Pending' }}
          </BaseBadge>
          <BaseButton 
            v-if="form.status === 'pending'" 
            type="button" 
            @click="confirmDelivery" 
            variant="success"
            class="ml-auto"
          >
            <i class="fas fa-check"></i>
            Confirm Delivery
          </BaseButton>
        </div>
        <p class="text-sm text-gray-600 mt-2">
          {{ form.status === 'confirmed' ? 'This delivery has been confirmed and inventory has been updated.' : 'Confirm this delivery to update inventory levels.' }}
        </p>
      </BaseCard>

      <!-- Actions -->
      <div class="flex justify-end gap-3 pb-6">
        <BaseButton type="button" @click="router.push('/deliveries')" variant="secondary">
          Cancel
        </BaseButton>
        <BaseButton v-if="!editMode" type="submit" :disabled="saving || form.items.length === 0" variant="primary" :loading="saving">
          <i class="fas fa-save" v-if="!saving"></i>
          {{ saving ? 'Saving...' : 'Create Delivery' }}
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
import BaseBadge from '../components/ui/BaseBadge.vue';

const router = useRouter();
const route = useRoute();

const editMode = computed(() => !!route.params.id);
const saving = ref(false);
const suppliers = ref([]);
const warehouses = ref([]);
const products = ref([]);

const form = reactive({
  supplier_id: '',
  warehouse_id: '',
  delivery_date: new Date().toISOString().split('T')[0],
  notes: '',
  items: [],
  status: 'pending',
  delivery_number: ''
});

onMounted(async () => {
  await Promise.all([fetchSuppliers(), fetchWarehouses(), fetchProducts()]);
  if (editMode.value) {
    await fetchDelivery();
  }
});

const fetchSuppliers = async () => {
  try {
    const response = await axios.get('/api/suppliers');
    suppliers.value = response.data.data;
  } catch (error) {
    console.error('Error fetching suppliers:', error);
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

const fetchDelivery = async () => {
  try {
    const response = await axios.get(`/api/supplier-deliveries/${route.params.id}`);
    const delivery = response.data.data;
    Object.assign(form, {
      delivery_number: delivery.delivery_number,
      supplier_id: delivery.supplier_id,
      warehouse_id: delivery.warehouse_id,
      delivery_date: delivery.delivery_date,
      notes: delivery.notes || '',
      status: delivery.status,
      items: delivery.items.map(item => ({
        id: item.id,
        product_id: item.product_id,
        quantity: item.quantity,
        cost_per_unit: item.cost_per_unit || 0
      }))
    });
  } catch (error) {
    console.error('Error fetching delivery:', error);
    alert('Failed to load delivery');
    router.push('/deliveries');
  }
};

const addItem = () => {
  form.items.push({
    product_id: '',
    quantity: 1,
    cost_per_unit: 0
  });
};

const removeItem = (index) => {
  form.items.splice(index, 1);
};

const loadProductDetails = (index) => {
  const product = products.value.find(p => p.id === form.items[index].product_id);
  if (product) {
    form.items[index].cost_per_unit = product.price || 0;
  }
};

const saveDelivery = async () => {
  if (form.items.length === 0) {
    alert('Please add at least one item');
    return;
  }

  saving.value = true;
  try {
    await axios.post('/api/supplier-deliveries', form);
    alert('Delivery created successfully!');
    router.push('/deliveries');
  } catch (error) {
    console.error('Error saving delivery:', error);
    alert(error.response?.data?.message || 'Failed to save delivery');
  } finally {
    saving.value = false;
  }
};

const confirmDelivery = async () => {
  if (!confirm('Are you sure you want to confirm this delivery? This will update inventory levels.')) {
    return;
  }

  try {
    await axios.post(`/api/supplier-deliveries/${route.params.id}/confirm`);
    alert('Delivery confirmed successfully!');
    form.status = 'confirmed';
  } catch (error) {
    console.error('Error confirming delivery:', error);
    alert(error.response?.data?.message || 'Failed to confirm delivery');
  }
};
</script>
