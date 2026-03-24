<script setup>
import { computed } from 'vue'
import { useUiStore } from '@/stores/uiStore'
import { useAuthStore } from '@/stores/authStore'
import { MoonIcon, SunIcon } from '@heroicons/vue/24/outline'
import { Bars3Icon } from '@heroicons/vue/24/outline'

const ui = useUiStore()
const auth = useAuthStore()

const initials = computed(() => {
  if (!auth.user?.name) return ''

  const names = auth.user.name.split(' ')
  return names.length === 1
    ? names[0][0].toUpperCase()
    : (names[0][0] + names[names.length - 1][0]).toUpperCase()
})
</script>

<template>
  <header class="h-20 bg-white dark:bg-gray-800 shadow-sm flex items-center justify-between px-8 transition-colors">

    <button
      @click="ui.toggleMobileSidebar"
      class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
    >
      <Bars3Icon class="w-6 h-6 text-gray-700 dark:text-gray-200" />
    </button>

    <!-- Busca -->
    <div class="w-1/3">
      <input
        type="text"
        placeholder="Buscar..."
        class="w-full px-4 py-2 rounded-xl bg-gray-100 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none transition"
      />
    </div>

    <!-- Ações -->
    <div class="flex items-center space-x-6">

      <button
        @click="ui.toggleDarkMode"
        class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
      >
        <SunIcon v-if="ui.darkMode" class="w-5 h-5 text-yellow-400" />
        <MoonIcon v-else class="w-5 h-5 text-gray-600 dark:text-gray-300" />
      </button>

      <div class="text-emerald-600 font-semibold">
        R$ 12.430,00
      </div>

      <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold">
       {{ initials }}
      </div>

    </div>

  </header>
</template>