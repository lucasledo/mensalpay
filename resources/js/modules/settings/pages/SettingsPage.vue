<script setup>
import { ref, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import SettingsTable from '../components/SettingsTable.vue'
import SettingModal from '../components/SettingModal.vue'
import settingService from '../services/settingService'

const settings = ref([])
const loading = ref(false)
const currentPage = ref(1)
const lastPage = ref(1)

const showModal = ref(false)
const selectedSetting = ref(null)

const fetchSettings = async () => {
  loading.value = true

  try {
    const { data } = await settingService.get({
      page: currentPage.value
    })

    settings.value = data.data
    currentPage.value = data.current_page
    lastPage.value = data.last_page
  } finally {
    loading.value = false
  }
}

const openCreate = () => {
  selectedSetting.value = null
  showModal.value = true
}

const openEdit = (setting) => {
  selectedSetting.value = setting
  showModal.value = true
}

onMounted(fetchSettings)
</script>

<template>
  <AppLayout>

    <!-- Header -->
    <div class="flex justify-between mb-8">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        System Settings
      </h1>

      <button
        @click="openCreate"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl shadow transition"
      >
        + New Setting
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-10 text-gray-500">
      Loading...
    </div>

    <!-- Table -->
    <SettingsTable
      v-else
      :settings="settings"
      @edit="openEdit"
      @refresh="fetchSettings"
    />

    <!-- Modal -->
    <SettingModal
      v-if="showModal"
      :setting="selectedSetting"
      @close="showModal = false"
      @saved="fetchSettings"
    />

  </AppLayout>
</template>