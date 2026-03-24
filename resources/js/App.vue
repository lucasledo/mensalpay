<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useUiStore } from '@/stores/uiStore'
import { useSettingsStore } from '@/stores/settingsStore'
import ToastContainer from '@/components/ToastContainer.vue'

const auth = useAuthStore()
const ui = useUiStore()
const settings = useSettingsStore()

onMounted(async () => {
  ui.initTheme()
  await auth.fetchUser()

  if (auth.isAuthenticated) {
    await settings.load()
  }
})
</script>

<template>
  <router-view />
  <ToastContainer />
</template>