import { createRouter, createWebHistory } from 'vue-router'
import type { RouteRecordRaw, NavigationGuardNext, RouteLocationNormalized } from 'vue-router'
import { useAuthStore } from '@/domains/auth/stores/authStore'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    redirect: '/trading',
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('@/domains/auth/views/LoginView.vue'),
    meta: { guest: true },
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('@/domains/auth/views/RegisterView.vue'),
    meta: { guest: true },
  },
  {
    path: '/trading',
    name: 'trading',
    component: () => import('@/domains/trading/views/TradingView.vue'),
    meta: { auth: true },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

let authChecked = false

router.beforeEach(
  async (
    to: RouteLocationNormalized,
    _from: RouteLocationNormalized,
    next: NavigationGuardNext
  ): Promise<void> => {
    const authStore = useAuthStore()
    const token = localStorage.getItem('token')

    if (!authChecked && token && !authStore.user) {
      authChecked = true
      try {
        await authStore.fetchUser()
      } catch {
      }
    }
    authChecked = true

    const isAuthenticated = !!authStore.token

    if (to.meta.auth && !isAuthenticated) {
      next({ name: 'login' })
    } else if (to.meta.guest && isAuthenticated) {
      next({ name: 'trading' })
    } else {
      next()
    }
  }
)

export default router
