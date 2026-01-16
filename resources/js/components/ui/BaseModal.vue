<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="modelValue"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        @click.self="closeModal"
      >
        <div 
          :class="modalClasses"
          class="bg-white dark:bg-gray-800 rounded-xl shadow-xl transform transition-all"
        >
          <!-- Header -->
          <div v-if="!hideHeader" class="flex justify-between items-center px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-800">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">
              <slot name="title">{{ title }}</slot>
            </h3>
            <button 
              @click="closeModal"
              class="p-2 text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all"
              title="Close"
            >
              <i class="fas fa-times"></i>
            </button>
          </div>

          <!-- Body -->
          <div :class="bodyClasses">
            <slot></slot>
          </div>

          <!-- Footer -->
          <div v-if="$slots.footer" class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
            <slot name="footer"></slot>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    required: true
  },
  title: {
    type: String,
    default: ''
  },
  size: {
    type: String,
    default: 'medium',
    validator: (value) => ['small', 'medium', 'large', 'xlarge'].includes(value)
  },
  padding: {
    type: String,
    default: 'normal',
    validator: (value) => ['compact', 'normal', 'large'].includes(value)
  },
  hideHeader: {
    type: Boolean,
    default: false
  },
  closeOnClickOutside: {
    type: Boolean,
    default: true
  }
})

const emit = defineEmits(['update:modelValue', 'close'])

const modalClasses = computed(() => {
  const sizes = {
    small: 'w-full max-w-md',
    medium: 'w-full max-w-2xl',
    large: 'w-full max-w-4xl',
    xlarge: 'w-full max-w-6xl'
  }
  
  return sizes[props.size]
})

const bodyClasses = computed(() => {
  const paddings = {
    compact: 'p-4',
    normal: 'p-6',
    large: 'p-8'
  }
  
  return paddings[props.padding]
})

const closeModal = () => {
  if (props.closeOnClickOutside) {
    emit('update:modelValue', false)
    emit('close')
  }
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .bg-white,
.modal-leave-active .bg-white {
  transition: transform 0.3s ease, opacity 0.3s ease;
}

.modal-enter-from .bg-white,
.modal-leave-to .bg-white {
  transform: scale(0.95);
  opacity: 0;
}
</style>
