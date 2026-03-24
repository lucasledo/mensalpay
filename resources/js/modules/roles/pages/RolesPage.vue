<script setup>
import { ref, onMounted } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import RolesTable from '../components/RolesTable.vue'
import RoleModal from '../components/RoleModal.vue'
import ConfirmationModal from '@/components/ConfirmationModal.vue'
import roleService from '../services/roleService'
import { useToastStore } from '@/stores/toastStore'
import { useAuthStore } from '@/stores/authStore'

const toast = useToastStore()
const auth = useAuthStore()

const roles = ref([])
const loading = ref(false)

const showModal = ref(false)
const selectedRole = ref(null)

const showDeleteModal = ref(false)
const roleToDelete = ref(null)

const fetchRoles = async () => {
  loading.value = true
  try {
    const response = await roleService.get()
    roles.value = response.data.data
  } catch {
    toast.show('Erro ao carregar roles', 'error')
  } finally {
    loading.value = false
  }
}

const openCreate = () => {
  selectedRole.value = null
  showModal.value = true
}

const openEdit = (role) => {
  selectedRole.value = role
  showModal.value = true
}

const openDelete = (role) => {
  roleToDelete.value = role
  showDeleteModal.value = true
}

const handleDelete = async () => {
  try {
    await roleService.delete(roleToDelete.value.id)
    toast.show('Role excluída com sucesso', 'success')
    showDeleteModal.value = false
    fetchRoles()
  } catch {
    toast.show('Erro ao excluir role', 'error')
  }
}

onMounted(fetchRoles)
</script>

<template>
  <AppLayout>

    <div class="flex justify-between mb-8">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
        Roles
      </h1>

      <button
        v-if="auth.hasPermission('roles.create')"
        @click="openCreate"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl shadow"
      >
        + Nova Role
      </button>
    </div>

    <RolesTable
      :roles="roles"
      @edit="openEdit"
      @delete="openDelete"
    />

    <RoleModal
      v-if="showModal"
      :role="selectedRole"
      @close="showModal = false"
      @saved="fetchRoles"
    />

    <ConfirmationModal
      :show="showDeleteModal"
      title="Confirmar exclusão"
      :message="`Deseja excluir ${roleToDelete?.name}?`"
      confirm-text="Excluir"
      @confirm="handleDelete"
      @cancel="showDeleteModal = false"
    />

  </AppLayout>
</template>