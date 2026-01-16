<template>
  <td :class="cellClasses">
    <slot></slot>
  </td>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  align: {
    type: String,
    default: 'left',
    validator: (value) => ['left', 'center', 'right'].includes(value)
  }
})

const cellClasses = computed(() => {
  const base = 'px-6 py-4 text-sm text-gray-700 dark:text-gray-300'
  
  const alignments = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right'
  }
  
  return [base, alignments[props.align]].join(' ')
})
</script>
