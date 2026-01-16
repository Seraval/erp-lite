<template>
  <div class="flex flex-col items-center justify-center p-16 text-center">
    <i :class="[icon, 'text-6xl text-gray-300 dark:text-gray-600 mb-4']"></i>
    <p class="text-gray-500 dark:text-gray-400 font-medium">{{ title }}</p>
    <p v-if="subtitle" class="text-sm text-gray-400 dark:text-gray-500 mt-2">{{ subtitle }}</p>
    <div v-if="$slots.action" class="mt-6">
      <slot name="action"></slot>
    </div>
  </div>
</template>

<script setup>
defineProps({
  icon: {
    type: String,
    default: 'fas fa-inbox'
  },
  title: {
    type: String,
    required: true
  },
  subtitle: {
    type: String,
    default: ''
  }
})
</script>
