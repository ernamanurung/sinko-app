import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../pages/Dashboard.vue'
import Login from '../pages/Login.vue'
import RencanaList from '../pages/PPIC/RencanaList.vue'
import RencanaForm from '../pages/PPIC/RencanaForm.vue'
import ProductList from '../pages/PPIC/ProductList.vue'
import ProductForm from '../pages/PPIC/ProductForm.vue'
import OrderList from '../pages/Produksi/OrderList.vue'
import OrderDetail from '../pages/Produksi/OrderDetail.vue'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresAuth: false }
  },
  {
    path: '/',
    name: 'Dashboard',
    component: Dashboard,
    meta: { requiresAuth: true }
  },
  {
    path: '/dashboard',
    redirect: '/',
    meta: { requiresAuth: true }
  },
  // PPIC Routes
  {
    path: '/ppic',
    redirect: '/ppic/rencana',
    meta: { requiresAuth: true, allowedRoles: ['manager', 'ppic'] }
  },
  {
    path: '/ppic/rencana',
    name: 'RencanaList',
    component: RencanaList,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'ppic'] }
  },
  {
    path: '/ppic/rencana/new',
    name: 'RencanaNew',
    component: RencanaForm,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'ppic'] }
  },
  {
    path: '/ppic/rencana/:id',
    name: 'RencanaDetail',
    component: RencanaForm,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'ppic'] }
  },
  {
    path: '/ppic/rencana/:id/edit',
    name: 'RencanaEdit',
    component: RencanaForm,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'ppic'] }
  },
  // PPIC Product Management Routes - Only PPIC staff can access
  {
    path: '/ppic/products',
    name: 'ProductList',
    component: ProductList,
    meta: { requiresAuth: true, allowedRoles: ['ppic'] }
  },
  {
    path: '/ppic/products/new',
    name: 'ProductNew',
    component: ProductForm,
    meta: { requiresAuth: true, allowedRoles: ['ppic'] }
  },
  {
    path: '/ppic/products/:id',
    name: 'ProductDetail',
    component: ProductForm,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['ppic'] }
  },
  {
    path: '/ppic/products/:id/edit',
    name: 'ProductEdit',
    component: ProductForm,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['ppic'] }
  },
  {
    path: '/ppic/reports',
    name: 'PPICReports',
    component: () => import('../pages/PPIC/PPICReports.vue'),
    meta: { requiresAuth: true, allowedRoles: ['ppic', 'manager'] }
  },
  // Produksi Routes
  {
    path: '/produksi',
    redirect: '/produksi/order',
    meta: { requiresAuth: true, allowedRoles: ['manager', 'produksi'] }
  },
  {
    path: '/produksi/order',
    name: 'OrderList',
    component: OrderList,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'produksi'] }
  },
  {
    path: '/produksi/order/:id',
    name: 'OrderDetail',
    component: OrderDetail,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'produksi'] }
  },
  {
    path: '/produksi/reports',
    name: 'ProductionReports',
    component: () => import('../pages/Produksi/ProductionReports.vue'),
    meta: { requiresAuth: true, allowedRoles: ['manager', 'produksi'] }
  },
  {
    path: '/produksi/order/:id/progress',
    name: 'OrderProgress',
    component: OrderDetail,
    props: true,
    meta: { requiresAuth: true, allowedRoles: ['manager', 'produksi'] }
  },
  // Catch all route
  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Router guards
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('access_token')
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  
  // Check if route requires authentication
  if (to.meta.requiresAuth) {
    if (!token) {
      // No token, redirect to login
      next('/login')
      return
    }
    
    // Check role-based access
    if (to.meta.allowedRoles && user && user.role) {
      const userRole = user.role
      const allowedRoles = to.meta.allowedRoles as string[]
      if (!allowedRoles.includes(userRole)) {
        // User doesn't have required role, redirect to dashboard
        next('/')
        return
      }
    }
  } else if (to.path === '/login' && token && user && user.role) {
    // Already logged in, redirect to appropriate page
    const userRole = user.role
    if (userRole === 'manager') {
      next('/dashboard')
    } else if (userRole === 'ppic') {
      next('/ppic')
    } else if (userRole === 'produksi') {
      next('/produksi')
    } else {
      next('/dashboard')
    }
    return
  }
  
  next()
})

export default router
