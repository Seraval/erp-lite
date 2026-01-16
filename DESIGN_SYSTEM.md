# ERP-Lite Design System

## Tailwind CSS Design Tokens

### Spacing
- **Card Padding**: `p-6` (24px)
- **Compact Areas**: `p-4` (16px)
- **Grid Gap**: `gap-6` (24px) for sections, `gap-4` (16px) for forms
- **Section Spacing**: `space-y-6` (24px vertical)
- **Form Spacing**: `space-y-4` (16px vertical)

### Shadows
- **Cards**: `shadow-sm` (subtle elevation)
- **Modals**: `shadow-xl` (prominent elevation)
- **Hover States**: `hover:shadow-md` (medium elevation on hover)
- **Active Navigation**: `shadow-sm` (subtle indicator)

### Border Radius
- **Cards/Containers**: `rounded-xl` (12px)
- **Inputs/Buttons**: `rounded-lg` (8px)
- **Badges/Pills**: `rounded-full` (fully rounded)
- **Icons**: `rounded-xl` for containers

### Colors

#### Primary (Blue)
- **Base**: `bg-blue-600`, `text-blue-600`
- **Hover**: `bg-blue-700`, `hover:text-blue-700`
- **Light BG**: `bg-blue-50`, `bg-blue-100`
- **Borders**: `border-blue-500`

#### Neutral (Gray)
- **Background**: `bg-gray-50`, `bg-gray-100`
- **Borders**: `border-gray-200`, `border-gray-300`
- **Text Primary**: `text-gray-900`
- **Text Secondary**: `text-gray-600`, `text-gray-500`

#### Status Colors
- **Success**: `bg-green-100 text-green-800`
- **Warning**: `bg-yellow-100 text-yellow-800`
- **Error**: `bg-red-100 text-red-800`
- **Info**: `bg-blue-100 text-blue-800`

### Typography

#### Headings
- **H1**: `text-2xl font-bold text-gray-900`
- **H2**: `text-lg font-bold text-gray-900`
- **H3**: `text-base font-semibold text-gray-900`

#### Body Text
- **Default**: `text-sm text-gray-700`
- **Small**: `text-xs text-gray-500`
- **Label**: `text-sm font-medium text-gray-700`

#### Uppercase Labels
- **All uppercase labels**: Add `tracking-wider` for better readability

## Component Patterns

### Buttons

#### Primary Button
```html
<button class="px-4 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-all shadow-sm hover:shadow-md flex items-center gap-2">
  <i class="fas fa-plus"></i>
  Button Text
</button>
```

#### Secondary Button
```html
<button class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all flex items-center gap-2">
  Button Text
</button>
```

#### Danger Button
```html
<button class="px-4 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-all shadow-sm">
  Delete
</button>
```

#### Icon Button
```html
<button class="p-2.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
  <i class="fas fa-edit"></i>
</button>
```

### Cards

#### Standard Card
```html
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
  <!-- Content -->
</div>
```

#### Card with Header
```html
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
    <h2 class="text-lg font-bold text-gray-900">Card Title</h2>
  </div>
  <div class="p-6">
    <!-- Content -->
  </div>
</div>
```

### Forms

#### Input Field
```html
<div>
  <label class="block text-sm font-medium text-gray-700 mb-2">
    Field Label <span class="text-red-500">*</span>
  </label>
  <input 
    type="text" 
    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
    placeholder="Enter value"
  />
</div>
```

#### Select Field
```html
<select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
  <option value="">Select option</option>
</select>
```

### Tables

#### Standard Table
```html
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
  <table class="w-full">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
          Column Header
        </th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <tr class="hover:bg-blue-50 transition-colors">
        <td class="px-6 py-4 text-sm text-gray-900">
          Cell Content
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Badges/Status Pills

#### Status Badge
```html
<span class="px-3 py-1.5 text-xs font-bold rounded-full bg-green-100 text-green-800">
  Active
</span>
```

### Empty States

#### Standard Empty State
```html
<div class="p-16 text-center">
  <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
  <p class="text-gray-500 font-medium">No items found</p>
  <p class="text-sm text-gray-400 mt-1">Get started by creating your first item</p>
</div>
```

### Loading States

#### Spinner
```html
<div class="p-16 text-center">
  <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
  <p class="text-sm text-gray-500 mt-4">Loading data...</p>
</div>
```

### Modals

#### Modal Container
```html
<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-6 z-50">
  <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
      <h3 class="text-xl font-bold text-gray-900">Modal Title</h3>
      <button class="text-gray-400 hover:text-gray-600 transition-colors">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="p-6">
      <!-- Modal Content -->
    </div>
  </div>
</div>
```

### Navigation

#### Sidebar Link (Active/Inactive)
```html
<router-link 
  class="flex items-center gap-3 px-4 py-2.5 text-gray-700 text-sm font-medium rounded-lg transition-all hover:bg-blue-50 hover:text-blue-600 [&.router-link-active]:bg-blue-100 [&.router-link-active]:text-blue-700 [&.router-link-active]:shadow-sm"
>
  <i class="fas fa-icon w-5 text-center"></i>
  <span>Link Text</span>
</router-link>
```

## Accessibility Guidelines

1. **Always include `title` or `aria-label`** for icon-only buttons
2. **Use semantic HTML** - `<button>` for actions, `<a>` for navigation
3. **Include focus states** - all interactive elements should have visible focus rings
4. **Color contrast** - maintain WCAG AA standards (4.5:1 for body text)
5. **Label all form fields** - use `<label>` elements with `for` attributes
6. **Disabled states** - use `disabled:opacity-50 disabled:cursor-not-allowed`

## Animation Guidelines

- **Transitions**: Use `transition-all` or specific properties like `transition-colors`
- **Duration**: Default 200ms-300ms for most transitions
- **Hover effects**: Subtle elevation changes (`hover:-translate-y-1`)
- **Loading animations**: Use Font Awesome's `fa-spin` utility

## Consistency Checklist

- [ ] All cards use `rounded-xl shadow-sm border border-gray-100`
- [ ] All inputs have `focus:ring-2 focus:ring-blue-500`
- [ ] All table headers use `text-xs font-bold text-gray-600 uppercase tracking-wider`
- [ ] All buttons have `transition-all` and icon spacing `gap-2`
- [ ] All hover states are smooth and predictable
- [ ] All empty states include icon, title, and subtitle
- [ ] All loading states show spinner with descriptive text

## File-Specific Patterns

### List Views (Customers, Products, Warehouses, etc.)
- Header section with title + action button
- Filter card with search + selects
- Table card with empty/loading states
- Pagination if applicable

### Form Pages (InvoiceForm, QuotationForm, etc.)
- Header with back button + title
- Cards for logical sections (Basic Info, Line Items, Summary)
- Sticky action buttons at bottom
- Consistent validation styling

### Dashboard
- Stats cards with icons and trends
- Recent activity tables
- Quick action panels
- Notification cards

