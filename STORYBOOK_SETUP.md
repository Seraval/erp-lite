# Storybook Setup Guide

## Overview

Storybook is a development environment for UI components. It allows you to browse a component library, view the different states of each component, and interactively develop and test components.

## 📦 Installation

### Step 1: Install Storybook

Run the following command in your project root:

```bash
npx storybook@latest init --type vue3
```

This will:
- Install Storybook and its dependencies
- Create a `.storybook` configuration folder
- Add example stories in `stories/` folder
- Add npm scripts to `package.json`

### Step 2: Configure Storybook for Tailwind CSS

Update `.storybook/preview.js`:

```js
import '../resources/css/app.css'

export const parameters = {
  actions: { argTypesRegex: "^on[A-Z].*" },
  controls: {
    matchers: {
      color: /(background|color)$/i,
      date: /Date$/,
    },
  },
  backgrounds: {
    default: 'light',
    values: [
      {
        name: 'light',
        value: '#ffffff',
      },
      {
        name: 'dark',
        value: '#1a202c',
      },
    ],
  },
}
```

Update `.storybook/main.js`:

```js
module.exports = {
  stories: [
    '../resources/js/components/**/*.stories.@(js|jsx|ts|tsx)',
  ],
  addons: [
    '@storybook/addon-links',
    '@storybook/addon-essentials',
    '@storybook/addon-interactions',
    '@storybook/addon-a11y', // Accessibility testing
  ],
  framework: {
    name: '@storybook/vue3-vite',
    options: {},
  },
  docs: {
    autodocs: 'tag',
  },
  viteFinal: async (config) => {
    // Merge with Vite config
    return config
  },
}
```

### Step 3: Create Component Stories

Create a stories file for each component. Example for `BaseButton.stories.js`:

```js
import BaseButton from './BaseButton.vue'

export default {
  title: 'Components/BaseButton',
  component: BaseButton,
  tags: ['autodocs'],
  argTypes: {
    variant: {
      control: 'select',
      options: ['primary', 'secondary', 'danger', 'success', 'icon'],
    },
    size: {
      control: 'select',
      options: ['small', 'medium', 'large'],
    },
    loading: {
      control: 'boolean',
    },
    disabled: {
      control: 'boolean',
    },
  },
}

export const Primary = {
  args: {
    variant: 'primary',
    default: 'Primary Button',
  },
}

export const Secondary = {
  args: {
    variant: 'secondary',
    default: 'Secondary Button',
  },
}

export const Danger = {
  args: {
    variant: 'danger',
    default: 'Delete',
    icon: 'fas fa-trash',
  },
}

export const Loading = {
  args: {
    variant: 'primary',
    loading: true,
    default: 'Saving...',
  },
}

export const Disabled = {
  args: {
    variant: 'primary',
    disabled: true,
    default: 'Disabled Button',
  },
}

export const WithIcon = {
  args: {
    variant: 'primary',
    icon: 'fas fa-plus',
    default: 'Add Item',
  },
}

export const IconOnly = {
  args: {
    variant: 'icon',
    icon: 'fas fa-edit',
    size: 'medium',
  },
}
```

### Step 4: Run Storybook

Add scripts to `package.json`:

```json
{
  "scripts": {
    "storybook": "storybook dev -p 6006",
    "build-storybook": "storybook build"
  }
}
```

Start Storybook:

```bash
npm run storybook
```

Visit `http://localhost:6006` to view your component library.

---

## 📝 Creating Stories for All Components

### BaseCard Story

Create `resources/js/components/ui/BaseCard.stories.js`:

```js
import BaseCard from './BaseCard.vue'
import BaseButton from './BaseButton.vue'

export default {
  title: 'Components/BaseCard',
  component: BaseCard,
  tags: ['autodocs'],
}

export const Default = {
  render: (args) => ({
    components: { BaseCard },
    setup() {
      return { args }
    },
    template: `
      <BaseCard v-bind="args">
        <p>This is the card content.</p>
      </BaseCard>
    `,
  }),
  args: {
    title: 'Card Title',
  },
}

export const WithGradientHeader = {
  render: (args) => ({
    components: { BaseCard },
    setup() {
      return { args }
    },
    template: `
      <BaseCard v-bind="args">
        <p>Card with gradient header background.</p>
      </BaseCard>
    `,
  }),
  args: {
    title: 'Gradient Card',
    gradient: true,
  },
}

export const WithFooter = {
  render: (args) => ({
    components: { BaseCard, BaseButton },
    setup() {
      return { args }
    },
    template: `
      <BaseCard v-bind="args">
        <p>Card with footer actions.</p>
        <template #footer>
          <BaseButton variant="secondary">Cancel</BaseButton>
          <BaseButton variant="primary">Save</BaseButton>
        </template>
      </BaseCard>
    `,
  }),
  args: {
    title: 'Form Card',
  },
}
```

### BaseModal Story

Create `resources/js/components/ui/BaseModal.stories.js`:

```js
import BaseModal from './BaseModal.vue'
import BaseButton from './BaseButton.vue'
import { ref } from 'vue'

export default {
  title: 'Components/BaseModal',
  component: BaseModal,
  tags: ['autodocs'],
}

export const Default = {
  render: (args) => ({
    components: { BaseModal, BaseButton },
    setup() {
      const showModal = ref(false)
      return { args, showModal }
    },
    template: `
      <div>
        <BaseButton @click="showModal = true">Open Modal</BaseButton>
        <BaseModal v-model="showModal" v-bind="args">
          <p>This is modal content.</p>
          <template #footer>
            <BaseButton variant="secondary" @click="showModal = false">Cancel</BaseButton>
            <BaseButton variant="primary" @click="showModal = false">Confirm</BaseButton>
          </template>
        </BaseModal>
      </div>
    `,
  }),
  args: {
    title: 'Modal Title',
    size: 'medium',
  },
}

export const Large = {
  render: (args) => ({
    components: { BaseModal, BaseButton },
    setup() {
      const showModal = ref(false)
      return { args, showModal }
    },
    template: `
      <div>
        <BaseButton @click="showModal = true">Open Large Modal</BaseButton>
        <BaseModal v-model="showModal" v-bind="args">
          <p>This is a large modal with more space for content.</p>
        </BaseModal>
      </div>
    `,
  }),
  args: {
    title: 'Large Modal',
    size: 'large',
  },
}
```

### BaseBadge Story

Create `resources/js/components/ui/BaseBadge.stories.js`:

```js
import BaseBadge from './BaseBadge.vue'

export default {
  title: 'Components/BaseBadge',
  component: BaseBadge,
  tags: ['autodocs'],
}

export const Success = {
  args: {
    variant: 'success',
    default: 'Active',
  },
}

export const Danger = {
  args: {
    variant: 'danger',
    default: 'Inactive',
  },
}

export const Warning = {
  args: {
    variant: 'warning',
    default: 'Pending',
  },
}

export const WithIcon = {
  args: {
    variant: 'success',
    icon: 'fas fa-check',
    default: 'Verified',
  },
}

export const AllVariants = {
  render: () => ({
    components: { BaseBadge },
    template: `
      <div class="flex gap-2 flex-wrap">
        <BaseBadge variant="default">Default</BaseBadge>
        <BaseBadge variant="success">Success</BaseBadge>
        <BaseBadge variant="warning">Warning</BaseBadge>
        <BaseBadge variant="danger">Danger</BaseBadge>
        <BaseBadge variant="info">Info</BaseBadge>
        <BaseBadge variant="primary">Primary</BaseBadge>
      </div>
    `,
  }),
}
```

---

## 🎨 Organizing Stories

### Recommended Structure

```
resources/js/components/ui/
├── BaseButton.vue
├── BaseButton.stories.js
├── BaseCard.vue
├── BaseCard.stories.js
├── BaseBadge.vue
├── BaseBadge.stories.js
├── BaseModal.vue
├── BaseModal.stories.js
└── ...
```

### Story Categories

Organize stories by category in Storybook:

- **Components**: Core UI components (Button, Card, Badge, etc.)
- **Forms**: Form-related components (Input, Select, Checkbox, etc.)
- **Tables**: Table components
- **Feedback**: Loading, Empty states, Alerts
- **Overlays**: Modals, Drawers, Tooltips
- **Utilities**: Animations, Transitions

---

## 🧪 Testing in Storybook

### Accessibility Testing

Install the a11y addon:

```bash
npm install -D @storybook/addon-a11y
```

Add to `.storybook/main.js` addons array. Now you can test accessibility in the "Accessibility" panel.

### Interaction Testing

Create interaction tests in stories:

```js
import { userEvent, within } from '@storybook/testing-library'
import { expect } from '@storybook/jest'

export const ClickButton = {
  args: {
    variant: 'primary',
    default: 'Click Me',
  },
  play: async ({ canvasElement }) => {
    const canvas = within(canvasElement)
    const button = canvas.getByRole('button')
    
    await userEvent.click(button)
    await expect(button).toHaveFocus()
  },
}
```

---

## 📦 Building Storybook

### Build for Production

```bash
npm run build-storybook
```

This creates a static build in `storybook-static/` that can be deployed to any static hosting service.

### Deploy to Netlify/Vercel

1. Build Storybook: `npm run build-storybook`
2. Deploy `storybook-static/` folder
3. Set build command: `npm run build-storybook`
4. Set publish directory: `storybook-static`

---

## 🎯 Best Practices

1. **Create Stories for All States**: Show all possible states (loading, error, empty, etc.)
2. **Use Controls**: Make props interactive with Storybook controls
3. **Document Props**: Use JSDoc comments for automatic documentation
4. **Group Related Stories**: Use categories to organize components
5. **Test Accessibility**: Always check the Accessibility panel
6. **Mobile Preview**: Test components on different viewport sizes
7. **Dark Mode**: Test all components in both light and dark themes

---

## 🔧 Troubleshooting

### Tailwind Classes Not Working

Make sure `resources/css/app.css` is imported in `.storybook/preview.js`.

### Font Awesome Icons Not Showing

Add Font Awesome to `.storybook/preview-head.html`:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
```

### Vue Router Links Breaking

Install `storybook-vue-router`:

```bash
npm install -D storybook-vue-router
```

Update `.storybook/preview.js`:

```js
import { vueRouter } from 'storybook-vue-router'

export const decorators = [vueRouter()]
```

---

## 📚 Additional Resources

- [Storybook for Vue Documentation](https://storybook.js.org/docs/vue/get-started/introduction)
- [Writing Stories](https://storybook.js.org/docs/vue/writing-stories/introduction)
- [Component Story Format (CSF)](https://storybook.js.org/docs/vue/api/csf)
- [Storybook Addons](https://storybook.js.org/addons)

---

**Last Updated:** January 16, 2026
