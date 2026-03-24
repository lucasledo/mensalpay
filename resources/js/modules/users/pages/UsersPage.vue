<script setup>
import { ref, onMounted, watch } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import UsersTable from '../components/UsersTable.vue'
import UserModal from '../components/UserModal.vue'
import ConfirmationModal from '@/components/ConfirmationModal.vue'
import userService from '../services/userService'
import { useToastStore } from '@/stores/toastStore'
import { useAuthStore } from '@/stores/authStore'

const toast = useToastStore()
const auth = useAuthStore()

/*
|--------------------------------------------------------------------------
| State
|--------------------------------------------------------------------------
*/

const users = ref([])
const meta = ref({
  current_page: 1,
  last_page: 1,
})

const filters = ref({
  search: '',
  status: '',
  page: 1
})

const loading = ref(false)

/*
|--------------------------------------------------------------------------
| Modal Control
|--------------------------------------------------------------------------
*/

const showModal = ref(false)
const selectedUser = ref(null)

const showDeleteModal = ref(false)
const userToDelete = ref(null)
const deleting = ref(false)

/*
|--------------------------------------------------------------------------
| Fetch Users
|--------------------------------------------------------------------------
*/

const fetchUsers = async () => {
  loading.value = true

  try {
    const response = await userService.get(filters.value)

    users.value = response.data.data

    meta.value = {
      current_page: response.data.current_page,
      last_page: response.data.last_page,
      per_page: response.data.per_page,
      total: response.data.total
    }

  } catch {
    toast.show('Erro ao carregar usuários', 'error')
  } finally {
    loading.value = false
  }
}

watch(() => filters.value.page, fetchUsers)

/*
|--------------------------------------------------------------------------
| Create / Edit
|--------------------------------------------------------------------------
*/

const openCreate = () => {
  selectedUser.value = null
  showModal.value = true
}

const openEdit = (user) => {
  selectedUser.value = user
  showModal.value = true
}

/*
|--------------------------------------------------------------------------
| Delete
|--------------------------------------------------------------------------
*/

const openDelete = (user) => {
  userToDelete.value = user
  showDeleteModal.value = true
}

const handleDelete = async () => {
  deleting.value = true

  try {
    await userService.delete(userToDelete.value.id)

    toast.show('Usuário excluído com sucesso', 'success')

    showDeleteModal.value = false
    userToDelete.value = null

    fetchUsers()

  } catch {
    toast.show('Erro ao excluir usuário', 'error')
  } finally {
    deleting.value = false
  }
}

onMounted(fetchUsers)
</script>

<template>
  <AppLayout>

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">

      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Usuários
      </h1>

      <button
        v-if="auth.hasPermission('users.create')"
        @click="openCreate"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl shadow transition"
      >
        + Novo Usuário
      </button>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow mb-6 flex flex-col md:flex-row gap-4">

        <input
          v-model="filters.search"
          @keyup.enter="fetchUsers"
          placeholder="Procurar por nome, email..."
          class="flex-1 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
        />

    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-10 text-gray-500">
      Loading...
    </div>

    <!-- Table -->
    <UsersTable
      v-else
      :users="users"
      @edit="openEdit"
      @delete="openDelete"
    />

    <!-- Pagination -->
    <div
      v-if="meta.last_page > 1"
      class="flex justify-end gap-2 mt-6"
    >
      <button
        :disabled="meta.current_page === 1"
        @click="filters.page--"
        class="px-3 py-1 rounded bg-gray-200 dark:bg-gray-700"
      >
        Prev
      </button>

      <span class="px-3 py-1">
        {{ meta.current_page }} / {{ meta.last_page }}
      </span>

      <button
        :disabled="meta.current_page === meta.last_page"
        @click="filters.page++"
        class="px-3 py-1 rounded bg-gray-200 dark:bg-gray-700"
      >
        Next
      </button>
    </div>

    <!-- Modal -->
    <UserModal
      v-if="showModal"
      :user="selectedUser"
      @close="showModal = false"
      @saved="fetchUsers"
    />

    <!-- Delete Confirmation -->
    <ConfirmationModal
      :show="showDeleteModal"
      title="Confirmar exclusão"
      :message="`Tem certeza que deseja excluir ${userToDelete?.name}?`"
      confirm-text="Excluir"
      cancel-text="Cancelar"
      :loading="deleting"
      @confirm="handleDelete"
      @cancel="showDeleteModal = false"
    />

  </AppLayout>
</template>