# Component Library Documentation

## Overview

This is the ERP-Lite reusable component library built with Vue.js 3 and Tailwind CSS. All components follow the design system established in `DESIGN_SYSTEM.md`.

## 🎯 Component Architecture

### Design Principles
- **Composition Over Configuration**: Components are composable and flexible
- **Accessibility First**: All components follow WCAG 2.1 AA standards
- **Type Safety**: Full TypeScript support (optional)
- **Dark Mode Ready**: All components support dark mode out of the box
- **Performance**: Optimized with lazy loading and minimal re-renders

---

## 📦 Available Components

### 1. BaseButton

Flexible button component with multiple variants and states.

**Props:**
- `variant` (String): 'primary' | 'secondary' | 'danger' | 'success' | 'icon' - Default: 'primary'
- `size` (String): 'small' | 'medium' | 'large' - Default: 'medium'
- `type` (String): 'button' | 'submit' | 'reset' - Default: 'button'
- `disabled` (Boolean): Disable the button - Default: false
- `loading` (Boolean): Show loading spinner - Default: false
- `icon` (String): FontAwesome icon class - Default: ''

**Events:**
- `@click`: Emitted when button is clicked

**Usage:**
```vue
<BaseButton variant="primary" icon="fas fa-plus" @click="handleClick">
  Add Item
</BaseButton>

<BaseButton variant="danger" :loading="isDeleting" @click="deleteItem">
  Delete
</BaseButton>

<BaseButton variant="icon" icon="fas fa-edit" size="small" />
```

---

### 2. BaseCard

Container component for content sections.

**Props:**
- `title` (String): Card title - Default: ''
- `padding` (String): 'none' | 'compact' | 'normal' | 'large' - Default: 'normal'
- `bordered` (Boolean): Show border - Default: true
- `shadow` (String): 'none' | 'sm' | 'md' | 'lg' | 'xl' - Default: 'sm'
- `rounded` (String): 'none' | 'lg' | 'xl' | '2xl' - Default: 'xl'
- `gradient` (Boolean): Use gradient header - Default: false

**Slots:**
- `header`: Custom header content
- `default`: Card body content
- `footer`: Footer content

**Usage:**
```vue
<BaseCard title="User Information" :gradient="true">
  <p>Card content goes here</p>
  
  <template #footer>
    <BaseButton variant="secondary">Cancel</BaseButton>
    <BaseButton variant="primary">Save</BaseButton>
  </template>
</BaseCard>
```

---

### 3. BaseBadge

Status badge component for labels and indicators.

**Props:**
- `variant` (String): 'default' | 'success' | 'warning' | 'danger' | 'info' | 'primary' - Default: 'default'
- `size` (String): 'small' | 'medium' | 'large' - Default: 'medium'
- `icon` (String): FontAwesome icon class - Default: ''
- `rounded` (Boolean): Use rounded-full - Default: true

**Usage:**
```vue
<BaseBadge variant="success" icon="fas fa-check">Active</BaseBadge>
<BaseBadge variant="danger">Inactive</BaseBadge>
<BaseBadge variant="warning" size="small">Pending</BaseBadge>
```

---

### 4. BaseModal

Modal dialog component with animations.

**Props:**
- `modelValue` (Boolean): v-model for show/hide - Required
- `title` (String): Modal title - Default: ''
- `size` (String): 'small' | 'medium' | 'large' | 'xlarge' - Default: 'medium'
- `padding` (String): 'compact' | 'normal' | 'large' - Default: 'normal'
- `hideHeader` (Boolean): Hide header section - Default: false
- `closeOnClickOutside` (Boolean): Close on backdrop click - Default: true

**Events:**
- `@update:modelValue`: Emitted when modal visibility changes
- `@close`: Emitted when modal is closed

**Slots:**
- `title`: Custom title content
- `default`: Modal body content
- `footer`: Footer buttons

**Usage:**
```vue
<template>
  <BaseButton @click="showModal = true">Open Modal</BaseButton>
  
  <BaseModal v-model="showModal" title="Edit User" size="large">
    <form @submit.prevent="saveUser">
      <!-- Form fields -->
    </form>
    
    <template #footer>
      <BaseButton variant="secondary" @click="showModal = false">Cancel</BaseButton>
      <BaseButton variant="primary" type="submit">Save</BaseButton>
    </template>
  </BaseModal>
</template>

<script setup>
import { ref } from 'vue'
const showModal = ref(false)
</script>
```

---

### 5. BaseTable

Table wrapper component with consistent styling.

**Props:**
- `title` (String): Table title - Default: ''

**Slots:**
- `header`: Custom header content
- `thead`: Table header row (use TableHeader components)
- `default`: Table body rows (use TableRow and TableCell components)
- `footer`: Footer content (pagination, etc.)

**Usage:**
```vue
<BaseTable title="Users">
  <template #thead>
    <TableHeader>Name</TableHeader>
    <TableHeader>Email</TableHeader>
    <TableHeader align="right">Actions</TableHeader>
  </template>
  
  <TableRow v-for="user in users" :key="user.id">
    <TableCell>{{ user.name }}</TableCell>
    <TableCell>{{ user.email }}</TableCell>
    <TableCell align="right">
      <BaseButton variant="icon" icon="fas fa-edit" size="small" />
    </TableCell>
  </TableRow>
</BaseTable>
```

---

### 6. BaseInput

Form input component with validation support.

**Props:**
- `modelValue` (String | Number): v-model value - Required
- `type` (String): Input type - Default: 'text'
- `label` (String): Input label - Default: ''
- `placeholder` (String): Placeholder text - Default: ''
- `required` (Boolean): Required field - Default: false
- `disabled` (Boolean): Disabled state - Default: false
- `error` (String): Error message - Default: ''
- `hint` (String): Hint text - Default: ''
- `icon` (String): FontAwesome icon class - Default: ''
- `rows` (Number): Rows for textarea - Default: 3

**Events:**
- `@update:modelValue`: Emitted on input change
- `@blur`: Emitted on blur
- `@focus`: Emitted on focus

**Usage:**
```vue
<BaseInput
  v-model="form.email"
  type="email"
  label="Email Address"
  placeholder="user@example.com"
  icon="fas fa-envelope"
  :required="true"
  :error="errors.email"
  hint="We'll never share your email"
/>
```

---

### 7. EmptyState

Empty state placeholder with icon and message.

**Props:**
- `icon` (String): FontAwesome icon class - Default: 'fas fa-inbox'
- `title` (String): Main message - Required
- `subtitle` (String): Secondary message - Default: ''

**Slots:**
- `action`: Action button or link

**Usage:**
```vue
<EmptyState
  icon="fas fa-users"
  title="No users found"
  subtitle="Get started by adding your first user"
>
  <template #action>
    <BaseButton variant="primary" icon="fas fa-plus">Add User</BaseButton>
  </template>
</EmptyState>
```

---

### 8. LoadingState

Loading indicator component.

**Props:**
- `text` (String): Loading message - Default: 'Loading...'

**Usage:**
```vue
<LoadingState text="Loading users..." />
```

---

### 9. Skeleton Loaders

Pre-built skeleton loaders for different content types.

#### SkeletonTable
**Props:**
- `rows` (Number): Number of rows - Default: 5
- `columns` (Number): Number of columns - Default: 5
- `showHeader` (Boolean): Show header - Default: true
- `showFilters` (Boolean): Show filters - Default: true

#### SkeletonCard
**Props:**
- `showButton` (Boolean): Show button skeleton - Default: false

#### SkeletonForm
**Props:**
- `lines` (Number): Number of input lines - Default: 3

**Usage:**
```vue
<SkeletonTable v-if="loading" :rows="10" :columns="6" />
<SkeletonCard v-if="loading" :showButton="true" />
<SkeletonForm v-if="loading" :lines="5" />
```

---

### 10. ThemeToggle

Dark mode toggle button.

**Usage:**
```vue
<ThemeToggle />
```

Automatically handles dark mode state and persists to localStorage.

---

### 11. AnimatedTransition

Wrapper component for animations.

**Props:**
- `animation` (String): 'fade' | 'slide' | 'slide-up' | 'scale' | 'bounce' - Default: 'fade'
- `mode` (String): 'in-out' | 'out-in' | 'default' - Default: 'out-in'
- `appear` (Boolean): Animate on initial render - Default: false

**Usage:**
```vue
<AnimatedTransition animation="slide-up">
  <div v-if="show">Content to animate</div>
</AnimatedTransition>
```

---

### 12. RippleEffect

Material Design ripple effect wrapper.

**Props:**
- `tag` (String): HTML tag to render - Default: 'button'
- `disabled` (Boolean): Disable ripple - Default: false

**Usage:**
```vue
<RippleEffect tag="div" class="p-4 bg-blue-500 text-white rounded">
  Click me for ripple effect
</RippleEffect>
```

---

## 🎨 Dark Mode Support

All components support dark mode using Tailwind's `dark:` variant. To use dark mode:

1. Import the `useDarkMode` composable:
```js
import { useDarkMode } from '@/composables/useDarkMode'

const { isDark, toggleDark } = useDarkMode()
```

2. Use the `ThemeToggle` component in your layout:
```vue
<ThemeToggle />
```

3. Dark mode is automatically persisted to localStorage and respects system preferences.

---

## 📖 Usage Guide

### Installation

All components are already available in the project. Import them as needed:

```vue
<script setup>
import { BaseButton, BaseCard, BaseBadge } from '@/components/ui'
</script>
```

### Global Registration (Optional)

To use components globally without imports, register them in your main.js:

```js
import * as UIComponents from './components/ui'

Object.entries(UIComponents).forEach(([name, component]) => {
  app.component(name, component)
})
```

---

## 🧪 Testing

### Unit Tests

Components are designed to be testable with Vue Test Utils:

```js
import { mount } from '@vue/test-utils'
import { BaseButton } from '@/components/ui'

describe('BaseButton', () => {
  it('emits click event', async () => {
    const wrapper = mount(BaseButton)
    await wrapper.trigger('click')
    expect(wrapper.emitted('click')).toBeTruthy()
  })
  
  it('shows loading state', () => {
    const wrapper = mount(BaseButton, {
      props: { loading: true }
    })
    expect(wrapper.find('.fa-spinner').exists()).toBe(true)
  })
})
```

---

## 🚀 Performance Tips

1. **Lazy Load Heavy Components**: Use dynamic imports for modals and large tables
2. **Use Skeleton Loaders**: Improve perceived performance during data fetching
3. **Debounce Input Events**: For search inputs, use debounce to limit API calls
4. **Virtual Scrolling**: For tables with 1000+ rows, consider virtual scrolling

---

## 📚 Storybook Setup

To view all components in Storybook, follow the setup instructions in `STORYBOOK_SETUP.md`.

---

## 🤝 Contributing

When creating new components:

1. Follow the established naming convention (Base*, Table*, Skeleton*)
2. Support both light and dark modes
3. Include proper TypeScript types (if using TS)
4. Add comprehensive props validation
5. Document all props, events, and slots
6. Add usage examples
7. Include accessibility attributes (aria-*, role, etc.)
8. Test on mobile and desktop viewports

---

## 📝 Changelog

### Version 1.0.0 (January 2026)
- Initial component library release
- 15+ reusable components
- Full dark mode support
- Skeleton loaders
- Animation components
- Complete documentation

---

**Maintained by:** ERP-Lite Development Team  
**Last Updated:** January 16, 2026
