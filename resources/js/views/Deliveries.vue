<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Supplier Deliveries</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage incoming stock deliveries</p>
      </div>
      <BaseButton
        variant="primary"
        icon="fas fa-plus"
        @click="router.push('/deliveries/create')"
      >
        New Delivery
      </BaseButton>
    </div>

    <!-- Search and Filter -->
    <BaseCard>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <BaseInput
          v-model="searchQuery"
          type="text"
          placeholder="Search deliveries..."
          @input="debouncedSearch"
        />
        <select
          v-model="filters.supplier_id"
          @change="fetchDeliveries"
          class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
          <option value="">All Suppliers</option>
          <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
            {{ supplier.name }}
          </option>
        </select>
        <select
          v-model="filters.warehouse_id"
          @change="fetchDeliveries"
          class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
          <option value="">All Warehouses</option>
          <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
            {{ warehouse.name }}
          </option>
        </select>
        <select
          v-model="filters.status"
          @change="fetchDeliveries"
          class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
        >
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="confirmed">Confirmed</option>
        </select>
      </div>
    </BaseCard>

    <!-- Deliveries Table -->
    <SkeletonTable v-if="loading" :columns="7" :rows="5" />

    <EmptyState
      v-else-if="deliveries.length === 0"
      icon="fas fa-dolly"
      title="No deliveries found"
      description="Get started by creating your first delivery"
    />

    <BaseTable
      v-else
      :columns="tableColumns"
      :data="deliveries"
    >
      <template #delivery_number="{ row }">
        <div class="font-medium text-gray-900">{{ row.delivery_number }}</div>
        <div class="text-sm text-gray-500" v-if="row.notes">{{ row.notes }}</div>
      </template>

      <template #supplier="{ row }">
        {{ row.supplier?.name }}
      </template>

      <template #warehouse="{ row }">
        {{ row.warehouse?.name }}
      </template>

      <template #delivery_date="{ row }">
        {{ formatDate(row.delivery_date) }}
      </template>

      <template #items="{ row }">
        {{ row.items_count ?? (row.items?.length || 0) }} items
      </template>

      <template #status="{ row }">
        <BaseBadge :variant="row.status === 'confirmed' ? 'success' : 'warning'">
          {{ row.status === 'confirmed' ? 'Confirmed' : 'Pending' }}
        </BaseBadge>
      </template>

      <template #actions="{ row }">
        <div class="flex gap-2">
          <BaseButton
            variant="ghost"
            size="sm"
            icon="fas fa-eye"
            @click="router.push(`/deliveries/${row.id}`)"
            title="View Details"
          />
          <template v-if="row.status === 'pending'">
            <BaseButton
              variant="ghost"
              size="sm"
              icon="fas fa-edit"
              @click="openEditModal(row)"
              title="Edit"
            />
            <BaseButton
              variant="ghost"
              size="sm"
              icon="fas fa-check-circle"
              class="text-green-600 hover:text-green-800"
              @click="confirmDeliveryAction(row)"
              title="Confirm Delivery"
            />
            <BaseButton
              variant="ghost"
              size="sm"
              icon="fas fa-trash"
              class="text-red-600 hover:text-red-800"
              @click="confirmDelete(row)"
              title="Delete"
            />
          </template>
        </div>
      </template>
    </BaseTable>

    <!-- Pagination -->
    <BaseCard v-if="pagination.total > pagination.perPage" class="px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-600">
          Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} deliveries
        </div>
        <div class="flex gap-2">
          <BaseButton
            variant="outline"
            size="sm"
            @click="changePage(pagination.currentPage - 1)"
            :disabled="pagination.currentPage === 1"
          >
            Previous
          </BaseButton>
          <BaseButton
            variant="outline"
            size="sm"
            @click="changePage(pagination.currentPage + 1)"
            :disabled="pagination.currentPage === pagination.lastPage"
          >
            Next
          </BaseButton>
        </div>
      </div>
    </BaseCard>

    <!-- Create/Edit Modal -->
    <BaseModal
      :show="showModal"
      :title="editingDelivery ? 'Edit Delivery' : 'New Delivery'"
      size="xl"
      @close="closeModal"
    >
      <form @submit.prevent="saveDelivery" class="space-y-6">
        <!-- Delivery Information -->
        <div class="grid grid-cols-2 gap-4">
          <BaseInput
            v-model="form.delivery_number"
            label="Delivery Number"
            required
            placeholder="DEL-001"
          />

          <BaseInput
            v-model="form.delivery_date"
            type="date"
            label="Delivery Date"
            required
          />

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Supplier <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.supplier_id"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Select Supplier</option>
              <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                {{ supplier.name }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Warehouse <span class="text-red-500">*</span>
            </label>
            <select
              v-model="form.warehouse_id"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Select Warehouse</option>
              <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
                {{ warehouse.name }}
              </option>
            </select>
          </div>

          <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea
              v-model="form.notes"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Additional notes..."
            ></textarea>
          </div>
        </div>

        <!-- Line Items -->
        <div class="border-t border-gray-200 pt-6">
          <div class="flex justify-between items-center mb-4">
            <h4 class="text-sm font-semibold text-gray-900">Delivery Items</h4>
            <BaseButton
              type="button"
              variant="ghost"
              size="sm"
              icon="fas fa-plus"
              @click="addLineItem"
            >
              Add Item
            </BaseButton>
          </div>

          <div v-if="form.items.length === 0" class="text-center py-8 bg-gray-50 rounded-lg">
            <i class="fas fa-box-open text-4xl text-gray-300 mb-2"></i>
            <p class="text-gray-600">No items added yet</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="(item, index) in form.items"
              :key="index"
              class="grid grid-cols-12 gap-3 items-start bg-gray-50 p-3 rounded-lg"
            >
              <div class="col-span-5">
                <label class="block text-xs text-gray-600 mb-1">Product</label>
                <select
                  v-model="item.product_id"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="">Select Product</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }} ({{ product.sku }})
                  </option>
                </select>
              </div>

              <div class="col-span-3">
                <label class="block text-xs text-gray-600 mb-1">Quantity</label>
                <input
                  v-model.number="item.quantity"
                  type="number"
                  min="1"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="0"
                />
              </div>

              <div class="col-span-3">
                <label class="block text-xs text-gray-600 mb-1">Unit Cost</label>
                <input
                  v-model.number="item.unit_cost"
                  type="number"
                  step="0.01"
                  min="0"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="0.00"
                />
              </div>

              <div class="col-span-1 flex items-end">
                <BaseButton
                  type="button"
                  variant="ghost"
                  size="sm"
                  icon="fas fa-trash"
                  class="text-red-600 hover:text-red-800"
                  @click="removeLineItem(index)"
                  title="Remove"
                />
              </div>
            </div>
          </div>
        </div>
      </form>

      <template #footer>
        <div class="flex justify-end gap-3">
          <BaseButton
            variant="outline"
            @click="closeModal"
          >
            Cancel
          </BaseButton>
          <BaseButton
            variant="primary"
            :loading="saving"
            :disabled="form.items.length === 0"
            @click="saveDelivery"
          >
            {{ saving ? 'Saving...' : 'Save Delivery' }}
          </BaseButton>
        </div>
      </template>
    </BaseModal>

    <!-- View Details Modal -->
    <BaseModal
      :show="showViewModal"
      title="Delivery Details"
      size="lg"
      @close="showViewModal = false"
    >
      <div v-if="viewingDelivery" class="space-y-6">
        <!-- Delivery Info -->
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="text-sm text-gray-600">Delivery Number</label>
            <p class="font-medium text-gray-900">{{ viewingDelivery.delivery_number }}</p>
          </div>
          <div>
            <label class="text-sm text-gray-600">Status</label>
            <p>
              <BaseBadge :variant="viewingDelivery.status === 'confirmed' ? 'success' : 'warning'">
                {{ viewingDelivery.status === 'confirmed' ? 'Confirmed' : 'Pending' }}
              </BaseBadge>
            </p>
          </div>
          <div>
            <label class="text-sm text-gray-600">Supplier</label>
            <p class="font-medium text-gray-900">{{ viewingDelivery.supplier?.name }}</p>
          </div>
          <div>
            <label class="text-sm text-gray-600">Warehouse</label>
            <p class="font-medium text-gray-900">{{ viewingDelivery.warehouse?.name }}</p>
          </div>
          <div>
            <label class="text-sm text-gray-600">Delivery Date</label>
            <p class="font-medium text-gray-900">{{ formatDate(viewingDelivery.delivery_date) }}</p>
          </div>
          <div v-if="viewingDelivery.notes">
            <label class="text-sm text-gray-600">Notes</label>
            <p class="text-gray-900">{{ viewingDelivery.notes }}</p>
          </div>
        </div>

        <!-- Items Table -->
        <div class="border-t border-gray-200 pt-6">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Items</h4>
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Product</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-gray-700">Quantity</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-gray-700">Unit Cost</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-gray-700">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="item in viewingDelivery.items" :key="item.id">
                <td class="px-4 py-2 text-gray-900">{{ item.product?.name }}</td>
                <td class="px-4 py-2 text-right text-gray-700">{{ item.quantity }}</td>
                <td class="px-4 py-2 text-right text-gray-700">${{ item.unit_cost }}</td>
                <td class="px-4 py-2 text-right font-medium text-gray-900">
                  ${{ (item.quantity * item.unit_cost).toFixed(2) }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <template #footer>
        <BaseButton
          variant="outline"
          @click="showViewModal = false"
        >
          Close
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Delete Confirmation Modal -->
    <BaseModal
      :show="showDeleteModal"
      title="Delete Delivery"
      size="sm"
      @close="showDeleteModal = false"
    >
      <div class="text-center">
        <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
        <p class="text-gray-600 mb-6">
          Are you sure you want to delete delivery "{{ deliveryToDelete?.delivery_number }}"? This action cannot be undone.
        </p>
      </div>

      <template #footer>
        <div class="flex justify-center gap-3">
          <BaseButton
            variant="outline"
            @click="showDeleteModal = false"
          >
            Cancel
          </BaseButton>
          <BaseButton
            variant="danger"
            :loading="deleting"
            @click="deleteDelivery"
          >
            {{ deleting ? 'Deleting...' : 'Delete' }}
          </BaseButton>
        </div>
      </template>
    </BaseModal>

    <!-- Confirm Delivery Modal -->
    <BaseModal
      :show="showConfirmModal"
      title="Confirm Delivery"
      size="sm"
      @close="showConfirmModal = false"
    >
      <div class="text-center">
        <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
        <p class="text-gray-600 mb-6">
          Confirming this delivery will increase inventory. This action cannot be undone.
        </p>
      </div>

      <template #footer>
        <div class="flex justify-center gap-3">
          <BaseButton
            variant="outline"
            @click="showConfirmModal = false"
          >
            Cancel
          </BaseButton>
          <BaseButton
            variant="success"
            :loading="confirming"
            @click="confirmDelivery"
          >
            {{ confirming ? 'Confirming...' : 'Confirm' }}
          </BaseButton>
        </div>
      </template>
    </BaseModal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import BaseButton from '@/components/BaseButton.vue'
import BaseCard from '@/components/BaseCard.vue'
import BaseInput from '@/components/BaseInput.vue'
import BaseTable from '@/components/BaseTable.vue'
import BaseBadge from '@/components/BaseBadge.vue'
import BaseModal from '@/components/BaseModal.vue'
import SkeletonTable from '@/components/SkeletonTable.vue'
import EmptyState from '@/components/EmptyState.vue'

const router = useRouter()

const deliveries = ref([])
const suppliers = ref([])
const warehouses = ref([])
const products = ref([])
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const confirming = ref(false)
const searchQuery = ref('')
const showModal = ref(false)
const showViewModal = ref(false)
const showDeleteModal = ref(false)
const showConfirmModal = ref(false)
const editingDelivery = ref(null)
const viewingDelivery = ref(null)
const deliveryToDelete = ref(null)
const deliveryToConfirm = ref(null)

const filters = ref({
  supplier_id: '',
  warehouse_id: '',
  status: ''
})

const pagination = ref({
  currentPage: 1,
  perPage: 25,
  total: 0,
  lastPage: 1,
  from: 0,
  to: 0
})

const form = ref({
  delivery_number: '',
  supplier_id: '',
  warehouse_id: '',
  delivery_date: new Date().toISOString().split('T')[0],
  notes: '',
  items: []
})

const tableColumns = computed(() => [
  { key: 'delivery_number', label: 'Delivery #' },
  { key: 'supplier', label: 'Supplier' },
  { key: 'warehouse', label: 'Warehouse' },
  { key: 'delivery_date', label: 'Date' },
  { key: 'items', label: 'Items' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Actions' }
])

let searchTimeout = null

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchDeliveries()
  }, 300)
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const fetchDeliveries = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      search: searchQuery.value,
      ...filters.value
    }
    
    const response = await axios.get('/api/supplier-deliveries', { params })
    
    // ApiResponse format: {success: true, data: {data: [...], ...pagination}}
    if (response.data.success && response.data.data) {
      const apiData = response.data.data
      deliveries.value = apiData.data || []
      pagination.value = {
        currentPage: apiData.current_page || 1,
        perPage: apiData.per_page || 25,
        total: apiData.total || 0,
        lastPage: apiData.last_page || 1,
        from: apiData.from || 0,
        to: apiData.to || 0
      }
    } else {
      deliveries.value = []
      pagination.value = {
        currentPage: 1,
        perPage: 25,
        total: 0,
        lastPage: 1,
        from: 0,
        to: 0
      }
    }
  } catch (error) {
    console.error('Error fetching deliveries:', error)
    deliveries.value = []
    alert(error.response?.data?.message || 'Failed to load deliveries')
  } finally {
    loading.value = false
  }
}

const fetchSuppliers = async () => {
  try {
    const response = await axios.get('/api/suppliers', { params: { per_page: 1000 } })
    suppliers.value = response.data.success ? (response.data.data.data || []) : []
  } catch (error) {
    console.error('Error fetching suppliers:', error)
    suppliers.value = []
  }
}

const fetchWarehouses = async () => {
  try {
    const response = await axios.get('/api/warehouses', { params: { per_page: 1000 } })
    warehouses.value = response.data.success ? (response.data.data || []) : []
  } catch (error) {
    console.error('Error fetching warehouses:', error)
    warehouses.value = []
  }
}

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products', { params: { per_page: 1000 } })
    products.value = response.data.success ? (response.data.data || []) : []
  } catch (error) {
    console.error('Error fetching products:', error)
    products.value = []
  }
}

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.lastPage) {
    fetchDeliveries(page)
  }
}

const openCreateModal = () => {
  editingDelivery.value = null
  form.value = {
    delivery_number: '',
    supplier_id: '',
    warehouse_id: '',
    delivery_date: new Date().toISOString().split('T')[0],
    notes: '',
    items: []
  }
  showModal.value = true
}

const openEditModal = async (delivery) => {
  try {
    const { data } = await axios.get(`/api/supplier-deliveries/${delivery.id}`)
    editingDelivery.value = data.data
    
    form.value = {
        delivery_number: data.data.delivery_number,
        supplier_id: data.data.supplier?.id || '',
        warehouse_id: data.data.warehouse?.id || '',
        delivery_date: data.data.delivery_date,
        notes: data.data.notes || '',
        items: (data.data.items || []).map(item => ({
          id: item.id,
          product_id: item.product?.id || '',
          quantity: item.quantity,
          unit_cost: item.unit_cost
        }))
      }
    showModal.value = true
  } catch (error) {
    console.error('Error loading delivery:', error)
    alert('Failed to load delivery details')
  }
}

const closeModal = () => {
  showModal.value = false
  editingDelivery.value = null
}

const addLineItem = () => {
  form.value.items.push({
    product_id: '',
    quantity: 1,
    unit_cost: 0
  })
}

const removeLineItem = (index) => {
  form.value.items.splice(index, 1)
}

const saveDelivery = async () => {
  if (form.value.items.length === 0) {
    alert('Please add at least one item')
    return
  }

  saving.value = true
  try {
    if (editingDelivery.value) {
      await axios.put(`/api/supplier-deliveries/${editingDelivery.value.id}`, form.value)
    } else {
      await axios.post('/api/supplier-deliveries', form.value)
    }
    
    closeModal()
    fetchDeliveries(pagination.value.currentPage)
  } catch (error) {
    console.error('Error saving delivery:', error)
    alert(error.response?.data?.message || 'Failed to save delivery')
  } finally {
    saving.value = false
  }
}

const viewDelivery = async (delivery) => {
  try {
    const { data } = await axios.get(`/api/supplier-deliveries/${delivery.id}`)
    viewingDelivery.value = data.data
    showViewModal.value = true
  } catch (error) {
    console.error('Error loading delivery:', error)
    alert('Failed to load delivery details')
  }
}

const confirmDeliveryAction = (delivery) => {
  deliveryToConfirm.value = delivery
  showConfirmModal.value = true
}

const confirmDelivery = async () => {
  confirming.value = true
  try {
    await axios.post(`/api/supplier-deliveries/${deliveryToConfirm.value.id}/confirm`)
    showConfirmModal.value = false
    fetchDeliveries(pagination.value.currentPage)
  } catch (error) {
    console.error('Error confirming delivery:', error)
    alert(error.response?.data?.message || 'Failed to confirm delivery')
  } finally {
    confirming.value = false
  }
}

const confirmDelete = (delivery) => {
  deliveryToDelete.value = delivery
  showDeleteModal.value = true
}

const deleteDelivery = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/supplier-deliveries/${deliveryToDelete.value.id}`)
    showDeleteModal.value = false
    fetchDeliveries(pagination.value.currentPage)
  } catch (error) {
    console.error('Error deleting delivery:', error)
    alert(error.response?.data?.message || 'Failed to delete delivery')
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchDeliveries()
  fetchSuppliers()
  fetchWarehouses()
  fetchProducts()
})
</script>
