<template>
  <div class="space-y-4 animate-pulse">
    <div v-for="i in lines" :key="i" class="h-10 bg-gray-200 dark:bg-gray-700 rounded"></div>
  </div>
</template>

<script setup>
defineProps({
  lines: {
    type: Number,
    default: 3
  }
})
</script>
