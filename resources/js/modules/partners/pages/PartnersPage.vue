<script setup>
import { ref, watch, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import PartnersTable from '../components/PartnersTable.vue'
import PartnerFilters from '../components/PartnerFilters.vue'
import Pagination from '../components/Pagination.vue'
import PartnerModal from '../components/PartnerModal.vue'
import partnerService from '../services/partnerService'
import { useSettingsStore } from '@/stores/settingsStore'
import ConfirmationModal from '@/components/ConfirmationModal.vue'
import { useToastStore } from '@/stores/toastStore'
import { useAuthStore } from '@/stores/authStore'

/*
|--------------------------------------------------------------------------
| State
|--------------------------------------------------------------------------
*/
const settings = useSettingsStore()
const toast = useToastStore()
const auth = useAuthStore()

const partners = ref([])
const loading = ref(false)

const search = ref('')
const statusFilter = ref('')
const degreeFilter = ref('')
const currentPage = ref(1)
const lastPage = ref(1)
const total = ref(0)
const showDeleteModal = ref(false)
const partnerToDelete = ref(null)
const deleting = ref(false)

/*
|--------------------------------------------------------------------------
| Modal Control
|--------------------------------------------------------------------------
*/

const showModal = ref(false)
const selectedPartner = ref(null)

const openCreate = () => {
  selectedPartner.value = null
  showModal.value = true
}

const openEdit = (partner) => {
  selectedPartner.value = partner
  showModal.value = true
}

const openDelete = (partner) => {
  partnerToDelete.value = partner
  showDeleteModal.value = true
}

/*
|--------------------------------------------------------------------------
| Fetch Data
|--------------------------------------------------------------------------
*/

const fetchPartners = async () => {
  loading.value = true

  try {
    const { data } = await partnerService.get({
      search: search.value,
      status: statusFilter.value,
      degree: degreeFilter.value,
      page: currentPage.value,
      per_page: 10,
    })

    partners.value = data.data
    currentPage.value = data.current_page
    lastPage.value = data.last_page
    total.value = data.total

  } catch (error) {
    console.error('Error fetching partners:', error)
  } finally {
    loading.value = false
  }
}

const handleDelete = async () => {
  if (!partnerToDelete.value) return

  deleting.value = true

  try {
    await partnerService.delete(partnerToDelete.value.id)

    const label = settings.get('partner', 'Sócio')

    toast.show(`${label} excluído com sucesso`, 'success')

    showDeleteModal.value = false
    partnerToDelete.value = null

    await fetchPartners()

  } catch (error) {
    console.error(error)
    toast.show('Erro ao excluir registro', 'error')
  } finally {
    deleting.value = false
  }
}

/*
|--------------------------------------------------------------------------
| Watchers
|--------------------------------------------------------------------------
*/

// Quando filtros mudarem → volta para página 1
watch([search, statusFilter, degreeFilter], () => {
  currentPage.value = 1
  fetchPartners()
})

// Quando página mudar
watch(currentPage, () => {
  fetchPartners()
})

/*
|--------------------------------------------------------------------------
| Lifecycle
|--------------------------------------------------------------------------
*/

onMounted(() => {
  fetchPartners()
})
</script>

<template>
  <AppLayout>

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        {{ settings.get('partner') }}s
      </h1>

      <button
        v-if="auth.hasPermission('partners.create')"
        @click="openCreate"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl shadow transition"
      >
        + Novo {{ settings.get('partner') }}
      </button>
    </div>

    <!-- Filters -->
    <PartnerFilters
      v-model:search="search"
      v-model:status="statusFilter"
      v-model:degree="degreeFilter"
    />

    <!-- Loading -->
    <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-300">
      Carregando {{ settings.get('partner') }}...
    </div>

    <!-- Table -->
    <PartnersTable
      v-else
      :partners="partners"
      @edit="openEdit"
      @delete="openDelete"
    />

    <!-- Empty State -->
    <div
      v-if="!loading && partners.length === 0"
      class="text-center py-10 text-gray-500 dark:text-gray-300"
    >
      Nenhum {{ settings.get('partner') }} encontrado.
    </div>

    <!-- Pagination -->
    <Pagination
      v-if="lastPage > 1"
      :currentPage="currentPage"
      :totalPages="lastPage"
      @changePage="currentPage = $event"
    />

    <!-- Modal -->
    <PartnerModal
      v-if="showModal"
      :partner="selectedPartner"
      @close="showModal = false"
      @saved="fetchPartners"
    />

    <ConfirmationModal
      :show="showDeleteModal"
      :title="'Confirmar exclusão'"
      :message="`Tem certeza que deseja excluir ${partnerToDelete?.name}?`"
      confirm-text="Excluir"
      cancel-text="Cancelar"
      :loading="deleting"
      @confirm="handleDelete"
      @cancel="showDeleteModal = false"
    />

  </AppLayout>
</template>