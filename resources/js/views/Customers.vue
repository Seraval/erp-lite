<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Customers</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage customer information</p>
      </div>
      <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
        Add Customer
      </BaseButton>
    </div>

    <!-- Search and Filter -->
    <BaseCard>
      <div class="flex gap-4">
        <div class="flex-1">
          <BaseInput
            v-model="searchQuery"
            type="text"
            placeholder="Search customers..."
            icon="fas fa-search"
            @input="debouncedSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          @change="fetchCustomers"
          class="px-4 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </BaseCard>

    <!-- Customers Table -->
    <BaseCard :padding="'none'">
      <SkeletonTable v-if="loading" :rows="10" :columns="7" />
      
      <EmptyState
        v-else-if="customers.length === 0"
        icon="fas fa-users"
        title="No customers found"
        subtitle="Get started by adding your first customer"
      >
        <template #action>
          <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
            Add Customer
          </BaseButton>
        </template>
      </EmptyState>

      <BaseTable v-else>
        <template #thead>
          <TableHeader>Name</TableHeader>
          <TableHeader>Contact Person</TableHeader>
          <TableHeader>Email</TableHeader>
          <TableHeader>Phone</TableHeader>
          <TableHeader align="right">Credit Limit</TableHeader>
          <TableHeader>Status</TableHeader>
          <TableHeader>Actions</TableHeader>
        </template>
        
        <TableRow v-for="customer in customers" :key="customer.id">
          <TableCell>
            <div class="font-medium text-gray-900 dark:text-white">{{ customer.name }}</div>
            <div class="text-sm text-gray-500 dark:text-gray-400">{{ customer.address || '-' }}</div>
          </TableCell>
          <TableCell><span class="dark:text-gray-300">{{ customer.contact_person || '-' }}</span></TableCell>
          <TableCell><span class="dark:text-gray-300">{{ customer.email || '-' }}</span></TableCell>
          <TableCell><span class="dark:text-gray-300">{{ customer.phone || '-' }}</span></TableCell>
          <TableCell align="right"><span class="font-medium dark:text-gray-200">${{ customer.credit_limit || 0 }}</span></TableCell>
          <TableCell>
            <BaseBadge :variant="customer.is_active ? 'success' : 'default'">
              {{ customer.is_active ? 'Active' : 'Inactive' }}
            </BaseBadge>
          </TableCell>
          <TableCell>
            <div class="flex gap-2">
              <BaseButton variant="icon" size="small" @click="openEditModal(customer)" title="Edit">
                <i class="fas fa-edit"></i>
              </BaseButton>
              <BaseButton variant="icon" size="small" @click="confirmDelete(customer)" title="Delete">
                <i class="fas fa-trash text-red-600"></i>
              </BaseButton>
            </div>
          </TableCell>
        </TableRow>
      </BaseTable>

      <!-- Pagination -->
      <div v-if="pagination.total > pagination.perPage" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-600 dark:text-gray-400">
            Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} customers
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
      :title="editingCustomer ? 'Edit Customer' : 'Add New Customer'"
      size="large"
    >
      <form @submit.prevent="saveCustomer" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="col-span-2">
            <BaseInput
              v-model="form.name"
              label="Customer Name"
              :required="true"
              placeholder="Enter customer name"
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
            placeholder="customer@example.com"
          />

          <BaseInput
            v-model="form.phone"
            label="Phone"
            placeholder="+1234567890"
          />

          <BaseInput
            v-model.number="form.credit_limit"
            type="number"
            label="Credit Limit"
            placeholder="0.00"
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
        <BaseButton variant="primary" :loading="saving" @click="saveCustomer">
          Save Customer
        </BaseButton>
      </template>
    </BaseModal>
              <button
                type="submit"
                :disabled="saving"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <i v-if="saving" class="fas fa-spinner fa-spin mr-2"></i>
                {{ saving ? 'Saving...' : 'Save Customer' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <!-- Delete Confirmation Modal -->
    <BaseModal v-model="showDeleteModal" title="Delete Customer" size="small">
      <div class="text-center">
        <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
        <p class="text-gray-600 mb-6">
          Are you sure you want to delete "{{ customerToDelete?.name }}"? This action cannot be undone.
        </p>
      </div>
      
      <template #footer>
        <BaseButton variant="secondary" @click="showDeleteModal = false">Cancel</BaseButton>
        <BaseButton variant="danger" :loading="deleting" @click="deleteCustomer">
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

const customers = ref([])
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')
const showModal = ref(false)
const showDeleteModal = ref(false)
const editingCustomer = ref(null)
const customerToDelete = ref(null)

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
  credit_limit: 0,
  is_active: true
})

let searchTimeout = null

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchCustomers()
  }, 300)
}

const fetchCustomers = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      search: searchQuery.value,
      is_active: statusFilter.value
    }
    
    const response = await axios.get('/api/customers', { params })
    
    if (response.data.success && response.data.data) {
      customers.value = response.data.data
      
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
      customers.value = []
    }
  } catch (error) {
    console.error('Error fetching customers:', error)
    customers.value = []
    alert(error.response?.data?.message || 'Failed to load customers')
  } finally {
    loading.value = false
  }
}

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.lastPage) {
    fetchCustomers(page)
  }
}

const openCreateModal = () => {
  editingCustomer.value = null
  form.value = {
    name: '',
    contact_person: '',
    email: '',
    phone: '',
    address: '',
    credit_limit: 0,
    is_active: true
  }
  showModal.value = true
}

const openEditModal = (customer) => {
  editingCustomer.value = customer
  form.value = {
    name: customer.name,
    contact_person: customer.contact_person || '',
    email: customer.email || '',
    phone: customer.phone || '',
    address: customer.address || '',
    credit_limit: customer.credit_limit || 0,
    is_active: customer.is_active
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingCustomer.value = null
}

const saveCustomer = async () => {
  saving.value = true
  try {
    let response
    if (editingCustomer.value) {
      response = await axios.put(`/api/customers/${editingCustomer.value.id}`, form.value)
    } else {
      response = await axios.post('/api/customers', form.value)
    }
    
    if (response.data.success) {
      closeModal()
      fetchCustomers(pagination.value.currentPage)
    }
  } catch (error) {
    console.error('Error saving customer:', error)
    alert(error.response?.data?.message || 'Failed to save customer')
  } finally {
    saving.value = false
  }
}

const confirmDelete = (customer) => {
  customerToDelete.value = customer
  showDeleteModal.value = true
}

const deleteCustomer = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/customers/${customerToDelete.value.id}`)
    showDeleteModal.value = false
    fetchCustomers(pagination.value.currentPage)
  } catch (error) {
    console.error('Error deleting customer:', error)
    alert(error.response?.data?.message || 'Failed to delete customer')
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchCustomers()
})
</script>
