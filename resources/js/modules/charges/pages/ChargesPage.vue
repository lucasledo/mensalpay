<script setup>
import { ref, watch, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import ChargesTable from '../components/ChargesTable.vue'
import ChargeModal from '../components/ChargeModal.vue'
import ConfirmationModal from '@/components/ConfirmationModal.vue'
import chargeService from '../services/chargeService'
import ChargeFilters from '../components/ChargeFilters.vue'
import { useToastStore } from '@/stores/toastStore'

const toast = useToastStore()

const charges = ref([])
const currentPage = ref(1)
const lastPage = ref(1)
const total = ref(0)

const loading = ref(false)

const showModal = ref(false)
const selectedCharge = ref(null)

const showDeleteModal = ref(false)
const chargeToDelete = ref(null)

const filters = ref({
  search: '',
  type: '',
  page: currentPage.value
})

const fetchCharges = async () => {
  loading.value = true

  try {
    const { data } = await chargeService.list(filters.value)

    charges.value = data.data
    currentPage.value = data.current_page
    lastPage.value = data.last_page
    total.value = data.total

  } catch (error){
    console.log(error)
    toast.show('Erro ao carregar cobranças', 'error')
  } finally {
    loading.value = false
  }
}

const openCreate = () => {
  selectedCharge.value = null
  showModal.value = true
}

const openEdit = (charge) => {
  selectedCharge.value = charge
  showModal.value = true
}

const openDelete = (charge) => {
  chargeToDelete.value = charge
  showDeleteModal.value = true
}

const handleDelete = async () => {

  try {

    await chargeService.delete(chargeToDelete.value.id)

    toast.show('Cobrança excluída com sucesso')

    showDeleteModal.value = false

    fetchCharges()

  } catch {
    toast.show('Erro ao excluir cobrança', 'error')
  }

}

/*
|--------------------------------------------------------------------------
| Watchers
|--------------------------------------------------------------------------
*/

// Quando filtros mudarem → volta para página 1
watch([filters.search, filters.type], () => {
  currentPage.value = 1
  fetchCharges()
})

// Quando página mudar
watch(currentPage, () => {
  fetchCharges()
})

/*
|--------------------------------------------------------------------------
| Lifecycle
|--------------------------------------------------------------------------
*/

onMounted(() => {
  fetchCharges()
})
</script>

<template>
    <AppLayout>

        <div class="flex justify-between mb-8">

            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                Cobranças
            </h1>

            <button
                @click="openCreate"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl shadow"
                >
                + Nova Cobrança
            </button>
        </div>

        <ChargeFilters
            v-model:search="filters.search"
            v-model:type="filters.type"
            @filter="fetchCharges"
        />

        <!-- Loading -->
        <div v-if="loading" class="text-center py-10 text-gray-500 dark:text-gray-300">
          Carregando Cobranças...
        </div>

        <ChargesTable
            :charges="charges"
            @edit="openEdit"
            @delete="openDelete"
        />

        <ChargeModal
            v-if="showModal"
            :charge="selectedCharge"
            @close="showModal = false"
            @saved="fetchCharges"
        />

        <ConfirmationModal
            :show="showDeleteModal"
            title="Confirmar exclusão"
            :message="`Deseja excluir ${chargeToDelete?.title}?`"
            confirm-text="Excluir"
            @confirm="handleDelete"
            @cancel="showDeleteModal = false"
        />

    </AppLayout>
</template>