<template>
  <div :class="cardClasses">
    <div v-if="$slots.header || title" :class="headerClasses">
      <slot name="header">
        <h3 v-if="title" class="text-lg font-bold text-gray-900 dark:text-white">
          {{ title }}
        </h3>
      </slot>
    </div>
    
    <div :class="bodyClasses">
      <slot></slot>
    </div>
    
    <div v-if="$slots.footer" :class="footerClasses">
      <slot name="footer"></slot>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: ''
  },
  padding: {
    type: String,
    default: 'normal',
    validator: (value) => ['none', 'compact', 'normal', 'large'].includes(value)
  },
  bordered: {
    type: Boolean,
    default: true
  },
  shadow: {
    type: String,
    default: 'sm',
    validator: (value) => ['none', 'sm', 'md', 'lg', 'xl'].includes(value)
  },
  rounded: {
    type: String,
    default: 'xl',
    validator: (value) => ['none', 'lg', 'xl', '2xl'].includes(value)
  },
  gradient: {
    type: Boolean,
    default: false
  }
})

const cardClasses = computed(() => {
  const classes = ['bg-white dark:bg-gray-800 overflow-hidden']
  
  if (props.bordered) {
    classes.push('border border-gray-100 dark:border-gray-700')
  }
  
  if (props.shadow !== 'none') {
    classes.push(`shadow-${props.shadow}`)
  }
  
  if (props.rounded !== 'none') {
    classes.push(`rounded-${props.rounded}`)
  }
  
  return classes.join(' ')
})

const headerClasses = computed(() => {
  const paddings = {
    none: 'p-0',
    compact: 'px-4 py-3',
    normal: 'px-6 py-5',
    large: 'px-8 py-6'
  }
  
  const classes = [
    paddings[props.padding],
    'border-b border-gray-200 dark:border-gray-700'
  ]
  
  if (props.gradient) {
    classes.push('bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-800')
  } else {
    classes.push('bg-white dark:bg-gray-800')
  }
  
  return classes.join(' ')
})

const bodyClasses = computed(() => {
  const paddings = {
    none: 'p-0',
    compact: 'p-4',
    normal: 'p-6',
    large: 'p-8'
  }
  
  return paddings[props.padding]
})

const footerClasses = computed(() => {
  const paddings = {
    none: 'p-0',
    compact: 'px-4 py-3',
    normal: 'px-6 py-4',
    large: 'px-8 py-5'
  }
  
  return [
    paddings[props.padding],
    'border-t border-gray-200 bg-gray-50'
  ].join(' ')
})
</script>
