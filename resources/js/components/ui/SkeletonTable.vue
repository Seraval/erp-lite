<template>
  <div class="animate-pulse space-y-6">
    <!-- Header skeleton -->
    <div v-if="showHeader" class="flex justify-between items-center">
      <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-1/4"></div>
      <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded w-32"></div>
    </div>

    <!-- Filters skeleton -->
    <div v-if="showFilters" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
      <div class="grid grid-cols-4 gap-4">
        <div v-for="i in 4" :key="i" class="h-10 bg-gray-200 dark:bg-gray-700 rounded"></div>
      </div>
    </div>

    <!-- Table skeleton -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
      <!-- Table header -->
      <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex gap-4">
        <div v-for="i in columns" :key="i" class="h-4 bg-gray-200 dark:bg-gray-600 rounded flex-1"></div>
      </div>

      <!-- Table rows -->
      <div class="divide-y divide-gray-100 dark:divide-gray-700">
        <div v-for="row in rows" :key="row" class="px-6 py-4 flex gap-4">
          <div v-for="i in columns" :key="i" class="h-4 bg-gray-100 dark:bg-gray-600 rounded flex-1"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  rows: {
    type: Number,
    default: 5
  },
  columns: {
    type: Number,
    default: 5
  },
  showHeader: {
    type: Boolean,
    default: true
  },
  showFilters: {
    type: Boolean,
    default: true
  }
})
</script>
