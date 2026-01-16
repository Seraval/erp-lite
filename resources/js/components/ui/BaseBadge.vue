<template>
  <span :class="badgeClasses">
    <i v-if="icon" :class="[icon, 'mr-1.5']"></i>
    <slot></slot>
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  variant: {
    type: String,
    default: 'default',
    validator: (value) => ['default', 'success', 'warning', 'danger', 'info', 'primary'].includes(value)
  },
  size: {
    type: String,
    default: 'medium',
    validator: (value) => ['small', 'medium', 'large'].includes(value)
  },
  icon: {
    type: String,
    default: ''
  },
  rounded: {
    type: Boolean,
    default: true
  }
})

const badgeClasses = computed(() => {
  const base = 'inline-flex items-center font-bold'
  
  const variants = {
    default: 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
    success: 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400',
    warning: 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400',
    danger: 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400',
    info: 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400',
    primary: 'bg-blue-600 dark:bg-blue-700 text-white'
  }
  
  const sizes = {
    small: 'px-2 py-0.5 text-xs',
    medium: 'px-3 py-1.5 text-xs',
    large: 'px-4 py-2 text-sm'
  }
  
  const classes = [
    base,
    variants[props.variant],
    sizes[props.size]
  ]
  
  if (props.rounded) {
    classes.push('rounded-full')
  } else {
    classes.push('rounded-lg')
  }
  
  return classes.join(' ')
})
</script>
