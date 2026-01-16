<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Warehouses</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage warehouse locations</p>
      </div>
      <BaseButton
        variant="primary"
        icon="fas fa-plus"
        @click="openCreateModal"
      >
        Add Warehouse
      </BaseButton>
    </div>

    <!-- Search and Filter -->
    <BaseCard :padding="'normal'">
      <div class="flex gap-4">
        <div class="flex-1">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search warehouses..."
            class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            @input="debouncedSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          @change="fetchWarehouses"
          class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </BaseCard>

    <!-- Loading State with Skeleton -->
    <SkeletonTable v-if="loading" :rows="5" :columns="6" :showFilters="false" />

    <!-- Empty State -->
    <EmptyState
      v-else-if="warehouses.length === 0"
      icon="fas fa-warehouse"
      title="No warehouses found"
      subtitle="Get started by adding your first warehouse"
    >
      <template #action>
        <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
          Add Warehouse
        </BaseButton>
      </template>
    </EmptyState>

    <!-- Warehouses Table -->
    <BaseTable v-else>
      <template #thead>
        <TableHeader>Code</TableHeader>
        <TableHeader>Name</TableHeader>
        <TableHeader>Address</TableHeader>
        <TableHeader>Contact</TableHeader>
        <TableHeader>Status</TableHeader>
        <TableHeader>Actions</TableHeader>
      </template>

      <TableRow v-for="warehouse in warehouses" :key="warehouse.id">
        <TableCell>
          <div class="font-medium text-gray-900 dark:text-white">{{ warehouse.code }}</div>
        </TableCell>
        <TableCell>{{ warehouse.name }}</TableCell>
        <TableCell>
          <div class="text-sm">{{ warehouse.address || '-' }}</div>
        </TableCell>
        <TableCell>
          <div class="text-sm">{{ warehouse.contact_person || '-' }}</div>
          <div class="text-xs text-gray-500 dark:text-gray-400">{{ warehouse.phone || '-' }}</div>
        </TableCell>
        <TableCell>
          <BaseBadge :variant="warehouse.is_active ? 'success' : 'default'">
            {{ warehouse.is_active ? 'Active' : 'Inactive' }}
          </BaseBadge>
        </TableCell>
        <TableCell>
          <div class="flex gap-2">
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-boxes"
              @click="openWarehouseProducts(warehouse)"
              title="View Products"
            />
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-edit"
              @click="openEditModal(warehouse)"
              title="Edit"
            />
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-trash"
              @click="confirmDelete(warehouse)"
              title="Delete"
            />
          </div>
        </TableCell>
      </TableRow>
    </BaseTable>

      <!-- Pagination -->
      <div v-if="pagination.total > pagination.perPage" class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-600">
            Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} warehouses
          </div>
          <div class="flex gap-2">
            <button
              @click="changePage(pagination.currentPage - 1)"
              :disabled="pagination.currentPage === 1"
              :class="[
                'px-3 py-1 rounded border',
                pagination.currentPage === 1
                  ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                  : 'bg-white text-gray-700 hover:bg-gray-50'
              ]"
            >
              Previous
            </button>
            <button
              @click="changePage(pagination.currentPage + 1)"
              :disabled="pagination.currentPage === pagination.lastPage"
              :class="[
                'px-3 py-1 rounded border',
                pagination.currentPage === pagination.lastPage
                  ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                  : 'bg-white text-gray-700 hover:bg-gray-50'
              ]"
            >
              Next
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <BaseModal
      v-model="showModal"
      :title="editingWarehouse ? 'Edit Warehouse' : 'Add New Warehouse'"
      size="large"
    >
      <form @submit.prevent="saveWarehouse" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <BaseInput
            v-model="form.code"
            label="Warehouse Code"
            :required="true"
            placeholder="WH-001"
          />

          <BaseInput
            v-model="form.name"
            label="Warehouse Name"
            :required="true"
            placeholder="Enter warehouse name"
          />

          <BaseInput
            v-model="form.contact_person"
            label="Contact Person"
            placeholder="Enter contact person"
          />

          <BaseInput
            v-model="form.phone"
            label="Phone"
            type="tel"
            placeholder="+1234567890"
          />

          <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
            <select
              v-model="form.is_active"
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
              <option :value="true">Active</option>
              <option :value="false">Inactive</option>
            </select>
          </div>

          <BaseInput
            v-model="form.address"
            type="textarea"
            label="Address"
            placeholder="Enter complete address"
            :rows="3"
            class="col-span-2"
          />
        </div>
      </form>

      <template #footer>
        <BaseButton variant="secondary" @click="closeModal">
          Cancel
        </BaseButton>
        <BaseButton
          variant="primary"
          :loading="saving"
          @click="saveWarehouse"
        >
          Save Warehouse
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Warehouse Products Modal -->
    <Teleport to="body">
      <div
        v-if="showProductsModal"
        class="fixed inset-0 bg-transparent flex items-center justify-center z-50 p-4 overflow-y-auto"
        @click.self="showProductsModal = false"
      >
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl my-8">
          <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">
              Products in {{ selectedWarehouse?.name || 'Warehouse' }}
            </h3>
            <button @click="showProductsModal = false" class="text-gray-400 hover:text-gray-600">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <div class="p-6">
            <div v-if="warehouseProducts.length === 0" class="text-center py-8">
              <i class="fas fa-box-open text-4xl text-gray-300 mb-2"></i>
              <p class="text-gray-600">No products found in this warehouse.</p>
            </div>

            <div v-else class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 uppercase">SKU</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 uppercase">Product</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-700 uppercase">Quantity</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr v-for="item in warehouseProducts" :key="item.product.id">
                    <td class="px-4 py-2 text-gray-700">{{ item.product.sku }}</td>
                    <td class="px-4 py-2">
                      <div class="font-medium text-gray-900">{{ item.product.name }}</div>
                      <div class="text-xs text-gray-500">{{ item.product.part_number || '-' }}</div>
                    </td>
                    <td class="px-4 py-2 text-right font-medium text-gray-900">
                      {{ item.quantity }} {{ item.product.unit_of_measure || 'pcs' }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
            <button
              @click="showProductsModal = false"
              class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Delete Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="showDeleteModal"
        class="fixed inset-0 bg-transparent flex items-center justify-center z-50"
        @click.self="showDeleteModal = false"
      >
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6">
          <div class="text-center">
            <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete Warehouse</h3>
            <p class="text-gray-600 mb-6">
              Are you sure you want to delete "{{ warehouseToDelete?.name }}"? This action cannot be undone.
            </p>
          </div>
          <div class="flex justify-center gap-3">
            <button
              @click="showDeleteModal = false"
              class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
            >
              Cancel
            </button>
            <button
              @click="deleteWarehouse"
              :disabled="deleting"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
            >
              <i v-if="deleting" class="fas fa-spinner fa-spin mr-2"></i>
              {{ deleting ? 'Deleting...' : 'Delete' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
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
} from '../components/ui'

const warehouses = ref([])
const products = ref([])
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')
const showModal = ref(false)
const showDeleteModal = ref(false)
const showProductsModal = ref(false)
const editingWarehouse = ref(null)
const warehouseToDelete = ref(null)
const selectedWarehouse = ref(null)
const warehouseProducts = ref([])

const pagination = ref({
  currentPage: 1,
  perPage: 25,
  total: 0,
  lastPage: 1,
  from: 0,
  to: 0
})

const form = ref({
  code: '',
  name: '',
  contact_person: '',
  phone: '',
  address: '',
  is_active: true
})

let searchTimeout = null

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchWarehouses()
  }, 300)
}

const fetchWarehouses = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      search: searchQuery.value,
      is_active: statusFilter.value
    }
    
    const response = await axios.get('/api/warehouses', { params })
    
    if (response.data.success && response.data.data) {
      warehouses.value = response.data.data
      
      if (response.data.meta) {
        pagination.value = {
          currentPage: response.data.meta.current_page || 1,
          perPage: response.data.meta.per_page || 25,
          total: response.data.meta.total || 0,
          lastPage: Math.ceil((response.data.meta.total || 0) / (response.data.meta.per_page || 25)),
          from: ((response.data.meta.current_page - 1) * response.data.meta.per_page) + 1,
          to: Math.min(response.data.meta.current_page * response.data.meta.per_page, response.data.meta.total)
        }
      }
    } else {
      warehouses.value = []
    }
  } catch (error) {
    console.error('Error fetching warehouses:', error)
    warehouses.value = []
    alert(error.response?.data?.message || 'Failed to load warehouses')
  } finally {
    loading.value = false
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
    fetchWarehouses(page)
  }
}

const openCreateModal = () => {
  editingWarehouse.value = null
  form.value = {
    code: '',
    name: '',
    contact_person: '',
    phone: '',
    address: '',
    is_active: true
  }
  showModal.value = true
}

const openEditModal = (warehouse) => {
  editingWarehouse.value = warehouse
  form.value = {
    code: warehouse.code,
    name: warehouse.name,
    contact_person: warehouse.contact_person || '',
    phone: warehouse.phone || '',
    address: warehouse.address || '',
    is_active: warehouse.is_active
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingWarehouse.value = null
}

const saveWarehouse = async () => {
  saving.value = true
  try {
    let response
    if (editingWarehouse.value) {
      response = await axios.put(`/api/warehouses/${editingWarehouse.value.id}`, form.value)
    } else {
      response = await axios.post('/api/warehouses', form.value)
    }
    
    if (response.data.success) {
      closeModal()
      fetchWarehouses(pagination.value.currentPage)
    }
  } catch (error) {
    console.error('Error saving warehouse:', error)
    alert(error.response?.data?.message || 'Failed to save warehouse')
  } finally {
    saving.value = false
  }
}

const confirmDelete = (warehouse) => {
  warehouseToDelete.value = warehouse
  showDeleteModal.value = true
}

const openWarehouseProducts = (warehouse) => {
  selectedWarehouse.value = warehouse
  const items = []
  products.value.forEach(product => {
    const inv = (product.inventory || []).find(i => i.warehouse_id === warehouse.id)
    if (inv && (inv.quantity_on_hand || 0) > 0) {
      items.push({
        product,
        quantity: inv.quantity_on_hand || 0
      })
    }
  })
  warehouseProducts.value = items
  showProductsModal.value = true
}

const deleteWarehouse = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/warehouses/${warehouseToDelete.value.id}`)
    showDeleteModal.value = false
    fetchWarehouses(pagination.value.currentPage)
  } catch (error) {
    console.error('Error deleting warehouse:', error)
    alert(error.response?.data?.message || 'Failed to delete warehouse')
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchWarehouses()
  fetchProducts()
})
</script>
