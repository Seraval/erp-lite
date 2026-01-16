<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Suppliers</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage supplier information</p>
      </div>
      <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
        Add Supplier
      </BaseButton>
    </div>

    <!-- Search and Filter -->
    <BaseCard>
      <div class="flex gap-4">
        <div class="flex-1">
          <BaseInput
            v-model="searchQuery"
            type="text"
            placeholder="Search suppliers..."
            icon="fas fa-search"
            @input="debouncedSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          @change="fetchSuppliers"
          class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </BaseCard>

    <!-- Suppliers Table -->
    <BaseCard :padding="'none'">
      <SkeletonTable v-if="loading" :rows="10" :columns="6" />
      
      <EmptyState
        v-else-if="suppliers.length === 0"
        icon="fas fa-truck"
        title="No suppliers found"
        subtitle="Get started by adding your first supplier"
      >
        <template #action>
          <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
            Add Supplier
          </BaseButton>
        </template>
      </EmptyState>

      <BaseTable v-else>
        <template #thead>
          <TableHeader>Name</TableHeader>
          <TableHeader>Contact Person</TableHeader>
          <TableHeader>Email</TableHeader>
          <TableHeader>Phone</TableHeader>
          <TableHeader>Status</TableHeader>
          <TableHeader>Actions</TableHeader>
        </template>
        
        <TableRow v-for="supplier in suppliers" :key="supplier.id">
          <TableCell>
            <div class="font-medium text-gray-900">{{ supplier.name }}</div>
            <div class="text-sm text-gray-500">{{ supplier.address }}</div>
          </TableCell>
          <TableCell>{{ supplier.contact_person || '-' }}</TableCell>
          <TableCell>{{ supplier.email || '-' }}</TableCell>
          <TableCell>{{ supplier.phone || '-' }}</TableCell>
          <TableCell>
            <BaseBadge :variant="supplier.is_active ? 'success' : 'default'">
              {{ supplier.is_active ? 'Active' : 'Inactive' }}
            </BaseBadge>
          </TableCell>
          <TableCell>
            <div class="flex gap-2">
              <BaseButton variant="icon" size="small" @click="openEditModal(supplier)" title="Edit">
                <i class="fas fa-edit"></i>
              </BaseButton>
              <BaseButton variant="icon" size="small" @click="confirmDelete(supplier)" title="Delete">
                <i class="fas fa-trash text-red-600"></i>
              </BaseButton>
            </div>
          </TableCell>
        </TableRow>
      </BaseTable>

      <!-- Pagination -->
      <div v-if="pagination.total > pagination.perPage" class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-600">
            Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} suppliers
          </div>
          <div class="flex gap-2">
            <BaseButton
              variant="secondary"
              size="small"
              @click="changePage(pagination.currentPage - 1)"
              :disabled="pagination.currentPage === 1"
            >
              Previous
            </BaseButton>
            <BaseButton
              variant="secondary"
              size="small"
              @click="changePage(pagination.currentPage + 1)"
              :disabled="pagination.currentPage === pagination.lastPage"
            >
              Next
            </BaseButton>
          </div>
        </div>
      </div>
    </BaseCard>

    <!-- Create/Edit Modal -->
    <BaseModal
      v-model="showModal"
      :title="editingSupplier ? 'Edit Supplier' : 'Add New Supplier'"
      size="large"
    >
      <form @submit.prevent="saveSupplier" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <BaseInput
              v-model="form.name"
              label="Supplier Name"
              :required="true"
              placeholder="Enter supplier name"
            />
          </div>

          <BaseInput
            v-model="form.contact_person"
            label="Contact Person"
            placeholder="Enter contact person"
          />

          <BaseInput
            v-model="form.email"
            type="email"
            label="Email"
            placeholder="supplier@example.com"
          />

          <BaseInput
            v-model="form.phone"
            label="Phone"
            placeholder="+1234567890"
          />

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select
              v-model="form.is_active"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option :value="true">Active</option>
              <option :value="false">Inactive</option>
            </select>
          </div>

          <div class="col-span-2">
            <BaseInput
              v-model="form.address"
              label="Address"
              type="textarea"
              :rows="3"
              placeholder="Enter complete address"
            />
          </div>
        </div>
      </form>
      
      <template #footer>
        <BaseButton variant="secondary" @click="closeModal">Cancel</BaseButton>
        <BaseButton variant="primary" :loading="saving" @click="saveSupplier">
          Save Supplier
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Delete Confirmation Modal -->
    <BaseModal v-model="showDeleteModal" title="Delete Supplier" size="small">
      <div class="text-center">
        <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
        <p class="text-gray-600 mb-6">
          Are you sure you want to delete "{{ supplierToDelete?.name }}"? This action cannot be undone.
        </p>
      </div>
      
      <template #footer>
        <BaseButton variant="secondary" @click="showDeleteModal = false">Cancel</BaseButton>
        <BaseButton variant="danger" :loading="deleting" @click="deleteSupplier">
          Delete
        </BaseButton>
      </template>
    </BaseModal>
  </div>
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

const suppliers = ref([])
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')
const showModal = ref(false)
const showDeleteModal = ref(false)
const editingSupplier = ref(null)
const supplierToDelete = ref(null)

const pagination = ref({
  currentPage: 1,
  perPage: 25,
  total: 0,
  lastPage: 1,
  from: 0,
  to: 0
})

const form = ref({
  name: '',
  contact_person: '',
  email: '',
  phone: '',
  address: '',
  is_active: true
})

let searchTimeout = null

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchSuppliers()
  }, 300)
}

const fetchSuppliers = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      search: searchQuery.value,
      is_active: statusFilter.value
    }
    
    const response = await axios.get('/api/suppliers', { params })
    
    // ApiResponse format: {success: true, data: {data: [...], ...pagination}}
    if (response.data.success && response.data.data) {
      const apiData = response.data.data
      suppliers.value = apiData.data || []
      pagination.value = {
        currentPage: apiData.current_page || 1,
        perPage: apiData.per_page || 25,
        total: apiData.total || 0,
        lastPage: apiData.last_page || 1,
        from: apiData.from || 0,
        to: apiData.to || 0
      }
    } else {
      suppliers.value = []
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
    console.error('Error fetching suppliers:', error)
    suppliers.value = []
    alert(error.response?.data?.message || 'Failed to load suppliers')
  } finally {
    loading.value = false
  }
}

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.lastPage) {
    fetchSuppliers(page)
  }
}

const openCreateModal = () => {
  editingSupplier.value = null
  form.value = {
    name: '',
    contact_person: '',
    email: '',
    phone: '',
    address: '',
    is_active: true
  }
  showModal.value = true
}

const openEditModal = (supplier) => {
  editingSupplier.value = supplier
  form.value = {
    name: supplier.name,
    contact_person: supplier.contact_person || '',
    email: supplier.email || '',
    phone: supplier.phone || '',
    address: supplier.address || '',
    is_active: supplier.is_active
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingSupplier.value = null
}

const saveSupplier = async () => {
  saving.value = true
  try {
    let response
    if (editingSupplier.value) {
      response = await axios.put(`/api/suppliers/${editingSupplier.value.id}`, form.value)
    } else {
      response = await axios.post('/api/suppliers', form.value)
    }
    
    if (response.data.success) {
      closeModal()
      fetchSuppliers(pagination.value.currentPage)
    }
  } catch (error) {
    console.error('Error saving supplier:', error)
    alert(error.response?.data?.message || 'Failed to save supplier')
  } finally {
    saving.value = false
  }
}

const confirmDelete = (supplier) => {
  supplierToDelete.value = supplier
  showDeleteModal.value = true
}

const deleteSupplier = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/suppliers/${supplierToDelete.value.id}`)
    showDeleteModal.value = false
    fetchSuppliers(pagination.value.currentPage)
  } catch (error) {
    console.error('Error deleting supplier:', error)
    alert(error.response?.data?.message || 'Failed to delete supplier')
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchSuppliers()
})
</script>
