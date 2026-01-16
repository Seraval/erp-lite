<template>
  <th :class="headerClasses">
    <slot></slot>
  </th>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  align: {
    type: String,
    default: 'left',
    validator: (value) => ['left', 'center', 'right'].includes(value)
  },
  sortable: {
    type: Boolean,
    default: false
  }
})

const headerClasses = computed(() => {
  const base = 'px-6 py-4 text-xs font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider'
  
  const alignments = {
    left: 'text-left',
    center: 'text-center',
    right: 'text-right'
  }
  
  const classes = [base, alignments[props.align]]
  
  if (props.sortable) {
    classes.push('cursor-pointer hover:text-gray-900 dark:hover:text-white transition-colors')
  }
  
  return classes.join(' ')
})
</script>
