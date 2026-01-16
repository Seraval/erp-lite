<template>
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 animate-pulse">
    <div class="space-y-4">
      <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded w-3/4"></div>
      <div class="h-4 bg-gray-100 dark:bg-gray-600 rounded w-full"></div>
      <div class="h-4 bg-gray-100 dark:bg-gray-600 rounded w-5/6"></div>
      <div v-if="showButton" class="h-10 bg-gray-200 dark:bg-gray-700 rounded w-32"></div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  showButton: {
    type: Boolean,
    default: false
  }
})
</script>
