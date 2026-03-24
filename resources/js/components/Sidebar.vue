<script setup>
import { useAuthStore } from '@/stores/authStore'
import { useUiStore } from '@/stores/uiStore'
import { useRoute } from 'vue-router'
import { useRouter } from 'vue-router'
import { computed } from 'vue'
import {
  HomeIcon,
  UsersIcon,
  CreditCardIcon,
  ChartBarIcon,
  ChevronLeftIcon,
  ChevronRightIcon,
  Cog6ToothIcon,
  ShieldCheckIcon,
} from '@heroicons/vue/24/outline'

const ui = useUiStore()
const route = useRoute()
const auth = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  await auth.logout()
  router.push('/login')
}

const menuItems = [
  { name: 'Dashboard', path: '/', icon: HomeIcon, badge: null, permissions: null },
  { name: 'Sócios', path: '/partners', icon: UsersIcon, badge: null, permissions: 'partners.view' },
  { name: 'Cobranças', path: '/charges', icon: CreditCardIcon, badge: null, permissions: 'charges.view' },
  { name: 'Configurações', path: '/settings', icon: Cog6ToothIcon, badge: null, permissions: 'settings.view' },
  { name: 'Usuários', path: '/users', icon: UsersIcon, badge: null, permissions: 'users.view' },
  { name: 'Roles', path: '/roles', icon: ShieldCheckIcon, badge: null, permissions: 'roles.view' }
]

// compute a filtered list so we don't try to access undefined permissions
const filteredMenuItems = computed(() => {
  return menuItems.filter(item => {
    // remove items where permissions is null OR user already has
    return (item.permissions == null || auth.hasPermission(item.permissions))
  })
})
</script>

<template>

  <!-- Overlay Mobile -->
  <div
    v-if="ui.mobileSidebarOpen"
    @click="ui.closeMobileSidebar"
    class="fixed inset-0 bg-black/40 z-40 lg:hidden"
  ></div>

   <!-- Sidebar -->
    <aside
      :class="[
        'fixed lg:relative z-50 h-full transition-all duration-300',
        ui.sidebarOpen ? 'lg:w-64' : 'lg:w-20',
        ui.mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
      class="bg-white dark:bg-gray-800 shadow-xl flex flex-col"
    >

    <!-- Logo -->
    <div class="h-20 flex items-center justify-between px-4 border-b dark:border-gray-700">

      <span
        v-if="ui.sidebarOpen"
        class="text-2xl font-bold text-emerald-600"
      >
        MensalPay
      </span>

      <button
        @click="ui.toggleSidebar"
        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
      >
        <ChevronLeftIcon v-if="ui.sidebarOpen" class="w-5 h-5" />
        <ChevronRightIcon v-else class="w-5 h-5" />
      </button>

    </div>

    <!-- Menu -->
    <nav class="flex-1 px-2 py-6 space-y-2">

      <RouterLink
        @click="ui.closeMobileSidebar"
        v-for="item in filteredMenuItems"
        :key="item.name"
        :to="item.path"
        class="relative flex items-center px-4 py-3 rounded-xl transition group"
        :class="route.path === item.path
          ? 'bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-400 font-semibold'
          : 'text-gray-600 dark:text-gray-300 hover:bg-emerald-50 dark:hover:bg-gray-700'"
      >
        
        <!-- Barra lateral ativa -->
        <span
          v-if="route.path === item.path"
          class="absolute left-0 top-0 h-full w-1 bg-emerald-500 rounded-r-full"
        ></span>

        <component :is="item.icon" class="w-5 h-5" />

        <span
          v-if="ui.sidebarOpen"
          class="ml-3 flex-1"
        >
          {{ item.name }}
        </span>

        <!-- Badge -->
        <span
          v-if="item.badge && ui.sidebarOpen"
          class="bg-emerald-500 text-white text-xs px-2 py-1 rounded-full"
        >
          {{ item.badge }}
        </span>

      </RouterLink>

    </nav>

    <!-- Footer -->
    <div class="p-4 border-t dark:border-gray-700">

      <div
        v-if="ui.sidebarOpen"
        class="text-sm text-gray-500 dark:text-gray-400"
      >
        {{ auth.user.name }}
      </div>

      <button
        @click="handleLogout"
        class="text-sm text-red-500 mt-2 hover:underline"
      >
        Sair
      </button>

    </div>

  </aside>
</template>