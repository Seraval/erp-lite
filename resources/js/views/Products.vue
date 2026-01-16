<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Products</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Manage product catalog</p>
      </div>
      <div class="flex items-center gap-3">
        <BaseButton
          variant="secondary"
          icon="fas fa-file-import"
          @click="openBulkModal"
        >
          Add Bulk
        </BaseButton>
        <BaseButton
          variant="primary"
          icon="fas fa-plus"
          @click="openCreateModal"
        >
          Add Product
        </BaseButton>
      </div>
    </div>

    <!-- Search and Filter -->
    <BaseCard :padding="'normal'">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search products..."
          class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
          @input="debouncedSearch"
        />
        <select
          v-model="filters.category"
          @change="fetchProducts"
          class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
        >
          <option value="">All Categories</option>
          <option value="Electronics">Electronics</option>
          <option value="Hardware">Hardware</option>
          <option value="Software">Software</option>
          <option value="Other">Other</option>
        </select>
        <select
          v-model="filters.is_active"
          @change="fetchProducts"
          class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </BaseCard>

    <!-- Loading State with Skeleton -->
    <SkeletonTable v-if="loading" :rows="10" :columns="7" :showFilters="false" />

    <!-- Empty State -->
    <EmptyState
      v-else-if="products.length === 0"
      icon="fas fa-box"
      title="No products found"
      subtitle="Get started by adding your first product"
    >
      <template #action>
        <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
          Add Product
        </BaseButton>
      </template>
    </EmptyState>

    <!-- Products Table -->
    <BaseTable v-else>
      <template #thead>
        <TableHeader>SKU</TableHeader>
        <TableHeader>Part Number</TableHeader>
        <TableHeader>Product Name</TableHeader>
        <TableHeader>Category</TableHeader>
        <TableHeader>Brand</TableHeader>
        <TableHeader align="right">Stock</TableHeader>
        <TableHeader align="right">Price</TableHeader>
        <TableHeader>Status</TableHeader>
        <TableHeader>Actions</TableHeader>
      </template>

      <TableRow v-for="product in products" :key="product.id">
        <TableCell>
          <div class="font-medium text-gray-900 dark:text-white">{{ product.sku }}</div>
        </TableCell>
        <TableCell>{{ product.part_number || '-' }}</TableCell>
        <TableCell>
          <div class="font-medium text-gray-900 dark:text-white">{{ product.name }}</div>
          <div class="text-sm text-gray-500 dark:text-gray-400">{{ product.description || '-' }}</div>
        </TableCell>
        <TableCell>{{ product.category || '-' }}</TableCell>
        <TableCell>{{ product.brand || '-' }}</TableCell>
        <TableCell align="right">
          <div class="font-medium text-gray-900 dark:text-white">{{ getTotalStock(product) }}</div>
          <div class="text-xs text-gray-500 dark:text-gray-400">{{ product.inventory?.length || 0 }} warehouse(s)</div>
        </TableCell>
        <TableCell align="right">
          <div class="font-medium text-gray-900 dark:text-white">${{ product.unit_price }}</div>
          <div class="text-xs text-gray-500 dark:text-gray-400">{{ product.unit_of_measure || 'pcs' }}</div>
        </TableCell>
        <TableCell>
          <BaseBadge :variant="product.is_active ? 'success' : 'default'">
            {{ product.is_active ? 'Active' : 'Inactive' }}
          </BaseBadge>
        </TableCell>
        <TableCell>
          <div class="flex gap-2">
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-edit"
              @click="openEditModal(product)"
              title="Edit"
            />
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-boxes"
              @click="viewStock(product)"
              title="Stock Management"
            />
            <BaseButton
              variant="icon"
              size="small"
              icon="fas fa-trash"
              @click="confirmDelete(product)"
              title="Delete"
            />
          </div>
        </TableCell>
      </TableRow>
    </BaseTable>

    <!-- Pagination -->
    <div v-if="pagination.total > pagination.perPage" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="text-sm text-gray-600 dark:text-gray-400">
          Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} products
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

    <!-- Create/Edit Modal -->
    <BaseModal
      v-model="showModal"
      :title="editingProduct ? 'Edit Product' : 'Add New Product'"
      size="large"
    >
      <form @submit.prevent="saveProduct" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <BaseInput
            v-model="form.sku"
            label="SKU"
            :required="true"
            placeholder="PRD-001"
          />

          <BaseInput
            v-model="form.part_number"
            label="Part Number"
            placeholder="P/N"
          />

          <BaseInput
            v-model="form.name"
            label="Product Name"
            :required="true"
            placeholder="Enter product name"
            class="col-span-2"
          />

          <BaseInput
            v-model="form.brand"
            label="Brand"
            placeholder="Brand name"
          />

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
            <select
              v-model="form.category"
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
              <option value="">Select Category</option>
              <option value="Electronics">Electronics</option>
              <option value="Hardware">Hardware</option>
              <option value="Software">Software</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <BaseInput
            v-model.number="form.unit_price"
            type="number"
            label="Unit Price"
            :required="true"
            placeholder="0.00"
            step="0.01"
            min="0"
          />

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Unit of Measure</label>
            <select
              v-model="form.unit_of_measure"
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
              <option value="pcs">Pieces</option>
              <option value="box">Box</option>
              <option value="kg">Kilogram</option>
              <option value="liter">Liter</option>
              <option value="meter">Meter</option>
            </select>
          </div>

          <BaseInput
            v-model="form.description"
            type="textarea"
            label="Description"
            placeholder="Product description"
            :rows="3"
            class="col-span-2"
          />

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
            <select
              v-model="form.is_active"
              class="w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
              <option :value="true">Active</option>
              <option :value="false">Inactive</option>
            </select>
          </div>
        </div>
      </form>

      <template #footer>
        <BaseButton variant="secondary" @click="closeModal">
          Cancel
        </BaseButton>
        <BaseButton
          variant="primary"
          :loading="saving"
          @click="saveProduct"
        >
          Save Product
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Stock Management Modal -->
    <BaseModal
      v-model="showStockModal"
      :title="'Stock Management - ' + (stockProduct?.name || 'Product')"
      size="large"
    >
      <div>
            <div v-if="!stockProduct?.inventory?.length" class="text-center py-8">
              <i class="fas fa-box-open text-4xl text-gray-300 mb-2"></i>
              <p class="text-gray-600">No stock found for this product.</p>
              <p class="text-sm text-gray-500 mt-2">Use Deliveries to add stock to warehouses.</p>
            </div>

            <div v-else class="overflow-x-auto">
              <table class="w-full">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-700 uppercase">Warehouse</th>
                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-700 uppercase">Quantity</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr v-for="inv in stockProduct.inventory" :key="inv.id">
                    <td class="px-4 py-2 text-gray-700">{{ inv.warehouse?.name || 'Unknown' }}</td>
                    <td class="px-4 py-2 text-right font-medium text-gray-900">
                      {{ inv.quantity_on_hand || 0 }} {{ stockProduct.unit_of_measure || 'pcs' }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

      <template #footer>
        <router-link
          to="/deliveries"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
        >
          Add Stock via Delivery
        </router-link>
        <BaseButton variant="secondary" @click="showStockModal = false">
          Close
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Bulk Add Modal -->
    <BaseModal
      v-model="showBulkModal"
      title="Add Products in Bulk"
      size="large"
    >
      <div class="space-y-4">
            <p class="text-sm text-gray-600">
              Paste CSV rows (one product per line):
              <span class="font-medium">sku, part_number, name, brand, category, unit_price, unit_of_measure, is_active, description</span>
            </p>
            <textarea
              v-model="bulkText"
              rows="8"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="SKU001,PN-001,Product Name,Brand,Electronics,199.99,pcs,1,Description"
            ></textarea>
            <div v-if="bulkErrors.length" class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg p-3">
              <p class="font-medium mb-1">Please fix the following:</p>
              <ul class="list-disc list-inside">
                <li v-for="(err, idx) in bulkErrors" :key="idx">{{ err }}</li>
              </ul>
            </div>
          </div>

      <template #footer>
        <BaseButton variant="secondary" @click="showBulkModal = false">
          Cancel
        </BaseButton>
        <BaseButton
          variant="primary"
          :loading="bulkSaving"
          @click="saveBulk"
        >
          Save Bulk
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Delete Confirmation Modal -->
    <BaseModal
      v-model="showDeleteModal"
      title="Delete Product"
      size="small"
    >
      <div class="text-center">
        <i class="fas fa-exclamation-triangle text-5xl text-red-500 mb-4"></i>
        <p class="text-gray-600 dark:text-gray-400 mb-6">
          Are you sure you want to delete "{{ productToDelete?.name }}"? This action cannot be undone.
        </p>
      </div>

      <template #footer>
        <BaseButton variant="secondary" @click="showDeleteModal = false">
          Cancel
        </BaseButton>
        <BaseButton
          variant="danger"
          :loading="deleting"
          @click="deleteProduct"
        >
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

const products = ref([])
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const searchQuery = ref('')
const filters = ref({
  category: '',
  is_active: ''
})
const showModal = ref(false)
const showDeleteModal = ref(false)
const showStockModal = ref(false)
const showBulkModal = ref(false)
const editingProduct = ref(null)
const productToDelete = ref(null)
const stockProduct = ref(null)
const bulkText = ref('')
const bulkSaving = ref(false)
const bulkErrors = ref([])

const pagination = ref({
  currentPage: 1,
  perPage: 25,
  total: 0,
  lastPage: 1,
  from: 0,
  to: 0
})

const form = ref({
  sku: '',
  part_number: '',
  name: '',
  brand: '',
  category: '',
  description: '',
  unit_price: 0,
  unit_of_measure: 'pcs',
  is_active: true
})

let searchTimeout = null

const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchProducts()
  }, 300)
}

const fetchProducts = async (page = 1) => {
  loading.value = true
  try {
    const params = {
      page,
      search: searchQuery.value,
      ...filters.value
    }
    
    const response = await axios.get('/api/products', { params })
    
    if (response.data.success && response.data.data) {
      products.value = response.data.data
      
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
      products.value = []
    }
  } catch (error) {
    console.error('Error fetching products:', error)
    products.value = []
    alert(error.response?.data?.message || 'Failed to load products')
  } finally {
    loading.value = false
  }
}

const changePage = (page) => {
  if (page >= 1 && page <= pagination.value.lastPage) {
    fetchProducts(page)
  }
}

const openCreateModal = () => {
  editingProduct.value = null
  form.value = {
    sku: '',
    part_number: '',
    name: '',
    brand: '',
    category: '',
    description: '',
    unit_price: 0,
    unit_of_measure: 'pcs',
    is_active: true
  }
  showModal.value = true
}

const openEditModal = (product) => {
  editingProduct.value = product
  form.value = {
    sku: product.sku,
    part_number: product.part_number || '',
    name: product.name,
    brand: product.brand || '',
    category: product.category || '',
    description: product.description || '',
    unit_price: product.unit_price,
    unit_of_measure: product.unit_of_measure || 'pcs',
    is_active: product.is_active
  }
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  editingProduct.value = null
}

const saveProduct = async () => {
  saving.value = true
  try {
    let response
    if (editingProduct.value) {
      response = await axios.put(`/api/products/${editingProduct.value.id}`, form.value)
    } else {
      response = await axios.post('/api/products', form.value)
    }
    
    if (response.data.success) {
      closeModal()
      fetchProducts(pagination.value.currentPage)
    }
  } catch (error) {
    console.error('Error saving product:', error)
    alert(error.response?.data?.message || 'Failed to save product')
  } finally {
    saving.value = false
  }
}

const confirmDelete = (product) => {
  productToDelete.value = product
  showDeleteModal.value = true
}

const getTotalStock = (product) => {
  if (!product.inventory || product.inventory.length === 0) return 0
  return product.inventory.reduce((total, inv) => total + (inv.quantity_on_hand || 0), 0)
}

const viewStock = (product) => {
  stockProduct.value = product
  showStockModal.value = true
}

const openBulkModal = () => {
  bulkText.value = ''
  bulkErrors.value = []
  showBulkModal.value = true
}

const saveBulk = async () => {
  bulkErrors.value = []
  const lines = bulkText.value.split('\n').map(line => line.trim()).filter(Boolean)

  if (lines.length === 0) {
    bulkErrors.value.push('Please provide at least one product row.')
    return
  }

  const payloads = []
  lines.forEach((line, index) => {
    const parts = line.split(',').map(p => p.trim())
    if (parts.length < 7) {
      bulkErrors.value.push(`Line ${index + 1}: Not enough columns.`)
      return
    }

    const [sku, part_number, name, brand, category, unit_price, unit_of_measure, is_active = '1', description = ''] = parts

    if (!sku || !name) {
      bulkErrors.value.push(`Line ${index + 1}: SKU and name are required.`)
      return
    }

    payloads.push({
      sku,
      part_number: part_number || null,
      name,
      brand: brand || null,
      category: category || null,
      unit_price: parseFloat(unit_price || 0),
      unit_of_measure: unit_of_measure || 'pcs',
      is_active: is_active === '0' ? false : true,
      description: description || null
    })
  })

  if (bulkErrors.value.length) return

  bulkSaving.value = true
  try {
    await Promise.all(payloads.map(payload => axios.post('/api/products', payload)))
    showBulkModal.value = false
    fetchProducts(pagination.value.currentPage)
  } catch (error) {
    console.error('Error saving bulk products:', error)
    bulkErrors.value.push(error.response?.data?.message || 'Failed to save bulk products')
  } finally {
    bulkSaving.value = false
  }
}

const deleteProduct = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/products/${productToDelete.value.id}`)
    showDeleteModal.value = false
    fetchProducts(pagination.value.currentPage)
  } catch (error) {
    console.error('Error deleting product:', error)
    alert(error.response?.data?.message || 'Failed to delete product')
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchProducts()
})
</script>
