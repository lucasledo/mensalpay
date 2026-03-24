import { createRouter, createWebHistory } from 'vue-router'
import Dashboard from '../modules/dashboard/pages/DashboardPage.vue'
import LoginPage from '../modules/auth/pages/LoginPage.vue'
import PartnersPage from '../modules/partners/pages/PartnersPage.vue'
import SettingsPage from '../modules/settings/pages/SettingsPage.vue'
import UsersPage from '../modules/users/pages/UsersPage.vue'
import RolesPage from '../modules/roles/pages/RolesPage.vue'
import ChargesPage from '../modules/charges/pages/ChargesPage.vue'
import { useAuthStore } from '@/stores/authStore'

const routes = [
    {
        path: '/',
        name: 'dashboard',
        component: Dashboard,
        meta: { requiresAuth: true },
    },
    {
        path: '/login',
        name: 'login',
        component: LoginPage,
        meta: { guest: true },
    },
    {
        path: '/partners',
        name: 'partners',
        component: PartnersPage,
        meta: { requiresAuth: true },
    },
    {
      path: '/settings',
      name: 'settings',
      component: SettingsPage,
      meta: { requiresAuth: true, permissions: 'settings.view'},
    },
    {
      path: '/users',
      component: UsersPage,
      meta: { requiresAuth: true, permission: 'users.view' }
    },
    {
      path: '/roles',
      component: RolesPage,
      meta: { requiresAuth: true, permission: 'roles.view' }
    },
    {
      path: '/charges',
      component: ChargesPage,
      meta: { requiresAuth: true, permission: 'charges.view' }
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (!auth.initialized) {
    await auth.fetchUser()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { path: '/login' }
  }

  if (to.meta.guest && auth.isAuthenticated) {
    return { path: '/' }
  }

  if (to.meta.permission) {
    if (!auth.hasPermission(to.meta.permission)) {
      //return { path: '/' }
    }
  }
})

export default router