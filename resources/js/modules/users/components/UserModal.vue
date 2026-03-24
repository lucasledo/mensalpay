<script setup>
import { ref, watch, onMounted } from 'vue'
import userService from '../services/userService'
import { useToastStore } from '@/stores/toastStore'

const props = defineProps({
  user: Object
})

const emit = defineEmits(['close', 'saved'])

const toast = useToastStore()

const loading = ref(false)
const errors = ref({})
const rolesOptions = ref([])

const form = ref({
  name: '',
  email: '',
  password: '',
  roles: []
})

/*
|--------------------------------------------------------------------------
| Load Roles
|--------------------------------------------------------------------------
*/

onMounted(async () => {
  const response = await userService.roles()
  rolesOptions.value = response.data.data || response.data
})

/*
|--------------------------------------------------------------------------
| Edit Mode
|--------------------------------------------------------------------------
*/

watch(() => props.user, (val) => {
  if (!val) return

  form.value = {
    name: val.name ?? '',
    email: val.email ?? '',
    password: '',
    roles: val.roles ? val.roles.map(r => r.name) : []
  }
}, { immediate: true })

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

const handleSubmit = async () => {
  loading.value = true
  errors.value = {}

  try {

    if (props.user) {
      await userService.update(props.user.id, form.value)
      toast.show('Usuário atualizado com sucesso')
    } else {
      await userService.store(form.value)
      toast.show('Usuário criado com sucesso')
    }

    emit('saved')
    emit('close')

  } catch (e) {

    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
    } else {
      toast.show('Erro inesperado', 'error')
    }

  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

    <div class="bg-white dark:bg-gray-800 w-full max-w-2xl rounded-2xl shadow-2xl">

      <!-- Header -->
      <div class="px-6 pt-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
          {{ props.user ? 'Editar Usuário' : 'Novo Usuário' }}
        </h2>
      </div>

      <!-- Body -->
      <div class="px-6 py-6 grid md:grid-cols-2 gap-6">

        <!-- Nome -->
        <div>
          <label class="form-label">Nome</label>
          <input v-model="form.name" class="form-input w-full" />
          <p v-if="errors.name" class="text-sm text-red-500 mt-1">
            {{ errors.name[0] }}
          </p>
        </div>

        <!-- Email -->
        <div>
          <label class="form-label">Email</label>
          <input v-model="form.email" class="form-input w-full" />
          <p v-if="errors.email" class="text-sm text-red-500 mt-1">
            {{ errors.email[0] }}
          </p>
        </div>

        <!-- Senha -->
        <div>
          <label class="form-label">
            {{ props.user ? 'Nova Senha (opcional)' : 'Senha' }}
          </label>
          <input
            v-model="form.password"
            type="password"
            class="form-input w-full"
          />
          <p v-if="errors.password" class="text-sm text-red-500 mt-1">
            {{ errors.password[0] }}
          </p>
        </div>

        <!-- Role -->
        <div>
          <label class="form-label">Role</label>
          <select
          multiple
            v-model="form.roles"
            class="form-input w-full"
          >
            <option              
              v-for="(role, index) in rolesOptions"
              :key="role"
              :value="role"
            >
              {{ role }}
            </option>
          </select>
          <p v-if="errors.roles" class="text-sm text-red-500 mt-1">
            {{ errors.roles[0] }}
          </p>
        </div>

      </div>

      <!-- Footer -->
      <div class="flex justify-end gap-4 px-6 pb-6">
        <button
          @click="$emit('close')"
          class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-xl"
        >
          Cancelar
        </button>

        <button
          @click="handleSubmit"
          :disabled="loading"
          class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow disabled:opacity-50"
        >
          {{ loading ? 'Salvando...' : 'Salvar' }}
        </button>
      </div>

    </div>
  </div>
</template>