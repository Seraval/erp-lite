import { ref, watch } from 'vue'

// Shared state across all components
const isDark = ref(false)
let initialized = false

// Initialize dark mode and set up watcher (only once)
const initDarkMode = () => {
  if (initialized) return
  initialized = true

  // Check localStorage first
  const stored = localStorage.getItem('darkMode')
  if (stored !== null) {
    isDark.value = stored === 'true'
  } else {
    // Check system preference
    isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches
  }

  // Apply dark mode class immediately
  if (isDark.value) {
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }

  // Set up watcher (only once)
  watch(isDark, (newValue) => {
    console.log('🔄 Watcher triggered! New value:', newValue)
    console.log('📋 Before change, classList:', Array.from(document.documentElement.classList))
    if (newValue) {
      document.documentElement.classList.add('dark')
      console.log('✅ Added dark class')
    } else {
      document.documentElement.classList.remove('dark')
      console.log('❌ Removed dark class')
    }
    console.log('📋 After change, classList:', Array.from(document.documentElement.classList))
    console.log('🎯 Has dark class?', document.documentElement.classList.contains('dark'))
    localStorage.setItem('darkMode', String(newValue))
    console.log('💾 Saved to localStorage:', newValue)
    
    // Check again after a tiny delay
    setTimeout(() => {
      console.log('⏰ After timeout, classList:', Array.from(document.documentElement.classList))
      console.log('⏰ isDark value:', isDark.value)
    }, 100)
  })
}

// Initialize immediately when module loads
initDarkMode()

export function useDarkMode() {
  const toggleDark = () => {
    console.log('🌓 Toggle dark mode clicked! Current:', isDark.value)
    isDark.value = !isDark.value
    console.log('🌓 New value:', isDark.value)
    console.log('🌓 HTML class:', document.documentElement.className)
  }

  const setDark = (value) => {
    isDark.value = value
  }

  return {
    isDark,
    toggleDark,
    setDark
  }
}
