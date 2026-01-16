<template>
  <div class="flex items-center justify-center p-16 text-center">
    <div class="animate-spin rounded-full h-12 w-12 border-4 border-blue-600 dark:border-blue-500 border-t-transparent"></div>
    <p v-if="text" class="ml-4 text-sm text-gray-500 dark:text-gray-400">{{ text }}</p>
  </div>
</template>

<script setup>
defineProps({
  text: {
    type: String,
    default: 'Loading...'
  }
})
</script>
