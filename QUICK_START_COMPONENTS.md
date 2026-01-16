# UI Component Quick Start Guide

## 🚀 Getting Started

The ERP-Lite component library is ready to use! All components are located in `resources/js/components/ui/` and can be imported individually or as a group.

## 📦 Installation

No installation required! Components are already part of the project.

## 🎨 Basic Usage

### Method 1: Import Individual Components

```vue
<template>
  <div>
    <BaseButton variant="primary" @click="handleClick">
      Click Me
    </BaseButton>
  </div>
</template>

<script setup>
import { BaseButton } from '@/components/ui'

const handleClick = () => {
  console.log('Button clicked!')
}
</script>
```

### Method 2: Import Multiple Components

```vue
<script setup>
import { 
  BaseButton, 
  BaseCard, 
  BaseBadge,
  BaseModal 
} from '@/components/ui'
</script>
```

### Method 3: Global Registration (Optional)

Add to `resources/js/app.js`:

```js
import * as UIComponents from './components/ui'

// Register all UI components globally
Object.entries(UIComponents).forEach(([name, component]) => {
  app.component(name, component)
})
```

Then use without imports:

```vue
<template>
  <BaseButton variant="primary">No Import Needed!</BaseButton>
</template>
```

---

## 🎯 Common Patterns

### 1. CRUD List View with Table

```vue
<template>
  <div>
    <!-- Header with action -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Users</h1>
      <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
        Add User
      </BaseButton>
    </div>

    <!-- Filters Card -->
    <BaseCard class="mb-6" :padding="'normal'">
      <div class="grid grid-cols-4 gap-4">
        <BaseInput v-model="filters.search" placeholder="Search..." icon="fas fa-search" />
        <!-- More filters -->
      </div>
    </BaseCard>

    <!-- Loading State -->
    <SkeletonTable v-if="loading" :rows="10" :columns="5" />

    <!-- Data Table -->
    <BaseTable v-else-if="users.length > 0" title="All Users">
      <template #thead>
        <TableHeader>Name</TableHeader>
        <TableHeader>Email</TableHeader>
        <TableHeader>Status</TableHeader>
        <TableHeader align="right">Actions</TableHeader>
      </template>

      <TableRow v-for="user in users" :key="user.id">
        <TableCell>{{ user.name }}</TableCell>
        <TableCell>{{ user.email }}</TableCell>
        <TableCell>
          <BaseBadge :variant="user.active ? 'success' : 'danger'">
            {{ user.active ? 'Active' : 'Inactive' }}
          </BaseBadge>
        </TableCell>
        <TableCell align="right">
          <BaseButton variant="icon" icon="fas fa-edit" size="small" @click="editUser(user)" />
          <BaseButton variant="icon" icon="fas fa-trash" size="small" @click="deleteUser(user)" />
        </TableCell>
      </TableRow>
    </BaseTable>

    <!-- Empty State -->
    <EmptyState
      v-else
      icon="fas fa-users"
      title="No users found"
      subtitle="Get started by adding your first user"
    >
      <template #action>
        <BaseButton variant="primary" icon="fas fa-plus" @click="openCreateModal">
          Add User
        </BaseButton>
      </template>
    </EmptyState>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import {
  BaseButton,
  BaseCard,
  BaseTable,
  BaseBadge,
  BaseInput,
  TableHeader,
  TableCell,
  TableRow,
  EmptyState,
  SkeletonTable
} from '@/components/ui'

const users = ref([])
const loading = ref(true)
const filters = ref({ search: '' })

// Your logic here
</script>
```

### 2. Form Modal

```vue
<template>
  <div>
    <BaseButton @click="showModal = true">Edit User</BaseButton>

    <BaseModal v-model="showModal" title="Edit User" size="large">
      <form @submit.prevent="saveUser" class="space-y-4">
        <BaseInput
          v-model="form.name"
          label="Full Name"
          :required="true"
          :error="errors.name"
          icon="fas fa-user"
        />

        <BaseInput
          v-model="form.email"
          type="email"
          label="Email Address"
          :required="true"
          :error="errors.email"
          icon="fas fa-envelope"
        />

        <BaseInput
          v-model="form.bio"
          type="textarea"
          label="Bio"
          :rows="4"
          hint="Tell us about yourself"
        />
      </form>

      <template #footer>
        <BaseButton variant="secondary" @click="showModal = false">
          Cancel
        </BaseButton>
        <BaseButton variant="primary" :loading="saving" @click="saveUser">
          Save Changes
        </BaseButton>
      </template>
    </BaseModal>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { BaseButton, BaseModal, BaseInput } from '@/components/ui'

const showModal = ref(false)
const saving = ref(false)
const form = ref({ name: '', email: '', bio: '' })
const errors = ref({})

const saveUser = async () => {
  saving.value = true
  // Save logic
  saving.value = false
  showModal.value = false
}
</script>
```

### 3. Dashboard Stats Cards

```vue
<template>
  <div class="grid grid-cols-4 gap-6">
    <BaseCard v-for="stat in stats" :key="stat.label" class="hover:-translate-y-1 transition-transform">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500 font-medium">{{ stat.label }}</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ stat.value }}</p>
          <p class="text-sm text-gray-600 mt-1">
            <i :class="[stat.trend > 0 ? 'fas fa-arrow-up text-green-600' : 'fas fa-arrow-down text-red-600']"></i>
            {{ Math.abs(stat.trend) }}% from last month
          </p>
        </div>
        <div class="h-14 w-14 rounded-xl bg-gradient-to-br flex items-center justify-center"
             :class="stat.color">
          <i :class="[stat.icon, 'text-2xl text-white']"></i>
        </div>
      </div>
    </BaseCard>
  </div>
</template>

<script setup>
import { BaseCard } from '@/components/ui'

const stats = [
  { label: 'Total Users', value: '1,234', trend: 12, icon: 'fas fa-users', color: 'from-blue-500 to-blue-600' },
  { label: 'Revenue', value: '$45,231', trend: 8, icon: 'fas fa-dollar-sign', color: 'from-green-500 to-green-600' },
  { label: 'Orders', value: '892', trend: -3, icon: 'fas fa-shopping-cart', color: 'from-purple-500 to-purple-600' },
  { label: 'Customers', value: '456', trend: 15, icon: 'fas fa-user-plus', color: 'from-orange-500 to-orange-600' },
]
</script>
```

### 4. Animated Page Transitions

```vue
<template>
  <AnimatedTransition animation="slide-up">
    <div v-if="show" class="p-6">
      <h2>Content appears with slide-up animation</h2>
    </div>
  </AnimatedTransition>
</template>

<script setup>
import { ref } from 'vue'
import { AnimatedTransition } from '@/components/ui'

const show = ref(true)
</script>
```

### 5. Dark Mode Toggle in Header

```vue
<template>
  <header class="bg-white dark:bg-gray-800 shadow-sm">
    <div class="flex items-center justify-between px-6 py-4">
      <h1 class="text-xl font-bold text-gray-900 dark:text-white">ERP Lite</h1>
      
      <div class="flex items-center gap-4">
        <!-- Notifications, user menu, etc. -->
        <ThemeToggle />
      </div>
    </div>
  </header>
</template>

<script setup>
import { ThemeToggle } from '@/components/ui'
</script>
```

---

## 🎨 Customization

### Button Variants

```vue
<!-- Primary (Blue) -->
<BaseButton variant="primary">Primary</BaseButton>

<!-- Secondary (Gray border) -->
<BaseButton variant="secondary">Secondary</BaseButton>

<!-- Danger (Red) -->
<BaseButton variant="danger">Delete</BaseButton>

<!-- Success (Green) -->
<BaseButton variant="success">Approve</BaseButton>

<!-- Icon Only -->
<BaseButton variant="icon" icon="fas fa-edit" />
```

### Badge Variants

```vue
<BaseBadge variant="success">Active</BaseBadge>
<BaseBadge variant="danger">Inactive</BaseBadge>
<BaseBadge variant="warning">Pending</BaseBadge>
<BaseBadge variant="info">Info</BaseBadge>
<BaseBadge variant="primary">Featured</BaseBadge>
```

### Card Styles

```vue
<!-- Compact padding -->
<BaseCard :padding="'compact'">Compact content</BaseCard>

<!-- With gradient header -->
<BaseCard title="Title" :gradient="true">Content</BaseCard>

<!-- Different shadows -->
<BaseCard :shadow="'xl'">Large shadow</BaseCard>

<!-- Different border radius -->
<BaseCard :rounded="'2xl'">Extra rounded</BaseCard>
```

---

## 🌙 Dark Mode

All components automatically support dark mode. Enable it:

```vue
<template>
  <ThemeToggle />
</template>

<script setup>
import { ThemeToggle } from '@/components/ui'
// Component handles everything automatically
</script>
```

Or control programmatically:

```vue
<script setup>
import { useDarkMode } from '@/composables/useDarkMode'

const { isDark, toggleDark, setDark } = useDarkMode()

// Toggle
toggleDark()

// Set specific value
setDark(true)  // Enable dark mode
setDark(false) // Disable dark mode

// Check current state
console.log(isDark.value) // true or false
</script>
```

---

## 📚 Complete Documentation

- **Component API Reference:** See [COMPONENT_LIBRARY.md](./COMPONENT_LIBRARY.md)
- **Design System:** See [DESIGN_SYSTEM.md](./DESIGN_SYSTEM.md)
- **Storybook Setup:** See [STORYBOOK_SETUP.md](./STORYBOOK_SETUP.md)
- **Refactoring Summary:** See [UI_REFACTORING_SUMMARY.md](./UI_REFACTORING_SUMMARY.md)

---

## 🎯 Best Practices

1. **Use Skeleton Loaders** - Better UX than spinners for tables/cards
2. **Leverage Slots** - Customize components without modifying source
3. **Dark Mode First** - Always test components in both themes
4. **Accessibility** - Use proper labels, titles, and ARIA attributes
5. **Consistent Spacing** - Use gap-4, gap-6 for layouts
6. **Validation** - Always show error states in forms
7. **Loading States** - Disable buttons during async operations

---

## 💡 Tips & Tricks

### Conditional Rendering

```vue
<!-- Show skeleton while loading -->
<SkeletonTable v-if="loading" />
<BaseTable v-else-if="data.length > 0" />
<EmptyState v-else />
```

### Form Validation

```vue
<BaseInput
  v-model="form.email"
  :error="errors.email ? 'Invalid email format' : ''"
/>
```

### Dynamic Badges

```vue
<BaseBadge :variant="status === 'active' ? 'success' : 'danger'">
  {{ status }}
</BaseBadge>
```

### Button Loading State

```vue
<BaseButton
  variant="primary"
  :loading="isSubmitting"
  :disabled="!isValid"
  @click="submit"
>
  {{ isSubmitting ? 'Saving...' : 'Save' }}
</BaseButton>
```

---

## 🐛 Troubleshooting

**Components not showing:**
- Check import path: `@/components/ui` (not `./components/ui`)
- Ensure component is exported in `index.js`

**Styles not working:**
- Make sure Tailwind CSS is imported in `resources/css/app.css`
- Run `npm run dev` to build CSS

**Dark mode not working:**
- Check `tailwind.config.js` has `darkMode: 'class'`
- Verify ThemeToggle is in your layout
- Clear localStorage if stuck

**Icons not showing:**
- Font Awesome must be loaded in your HTML
- Check CDN link in `welcome.blade.php`

---

## 🚀 Next Steps

1. **Test the components** - Import and use in your views
2. **Check dark mode** - Toggle between light/dark themes
3. **Read full docs** - Explore COMPONENT_LIBRARY.md for all features
4. **Setup Storybook** (Optional) - Follow STORYBOOK_SETUP.md
5. **Customize** - Adapt components to your needs

---

**Happy Coding! 🎉**
