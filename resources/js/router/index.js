import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: () => import('../views/Login.vue'),
    meta: { guest: true }
  },
  {
    path: '/',
    component: () => import('../layouts/DashboardLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'Dashboard',
        component: () => import('../views/Dashboard.vue')
      },
      {
        path: '/warehouses',
        name: 'Warehouses',
        component: () => import('../views/Warehouses.vue')
      },
      {
        path: '/products',
        name: 'Products',
        component: () => import('../views/Products.vue')
      },
      {
        path: '/suppliers',
        name: 'Suppliers',
        component: () => import('../views/Suppliers.vue')
      },
      {
        path: '/deliveries',
        name: 'Deliveries',
        component: () => import('../views/Deliveries.vue')
      },
      {
        path: '/customers',
        name: 'Customers',
        component: () => import('../views/Customers.vue')
      },
      {
        path: '/invoices',
        name: 'Invoices',
        component: () => import('../views/Invoices.vue')
      },
      {
        path: '/payments',
        name: 'Payments',
        component: () => import('../views/Payments.vue')
      },
      {
        path: '/quotations',
        name: 'Quotations',
        component: () => import('../views/Quotations.vue')
      }
    ]
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore();
  
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login');
  } else if (to.meta.guest && authStore.isAuthenticated) {
    next('/');
  } else {
    next();
  }
});

export default router;
