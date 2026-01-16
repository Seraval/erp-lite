<template>
  <component
    :is="tag"
    class="ripple-container"
    :class="containerClasses"
    @click="createRipple"
  >
    <slot></slot>
    <span 
      v-for="ripple in ripples" 
      :key="ripple.id" 
      class="ripple"
      :style="{
        left: ripple.x + 'px',
        top: ripple.y + 'px'
      }"
    ></span>
  </component>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  tag: {
    type: String,
    default: 'button'
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

const ripples = ref([])
let rippleId = 0

const containerClasses = computed(() => {
  return {
    'cursor-pointer': !props.disabled,
    'cursor-not-allowed opacity-50': props.disabled
  }
})

const createRipple = (event) => {
  if (props.disabled) return
  
  const rect = event.currentTarget.getBoundingClientRect()
  const x = event.clientX - rect.left
  const y = event.clientY - rect.top
  
  const newRipple = {
    id: rippleId++,
    x,
    y
  }
  
  ripples.value.push(newRipple)
  
  setTimeout(() => {
    ripples.value = ripples.value.filter(r => r.id !== newRipple.id)
  }, 600)
}
</script>

<script>
import { computed } from 'vue'
</script>

<style scoped>
.ripple-container {
  position: relative;
  overflow: hidden;
}

.ripple {
  position: absolute;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.6);
  transform: translate(-50%, -50%) scale(0);
  animation: ripple 0.6s ease-out;
  pointer-events: none;
}

@keyframes ripple {
  to {
    transform: translate(-50%, -50%) scale(10);
    opacity: 0;
  }
}
</style>
