<script setup>
import { ref, watch, onMounted } from 'vue'
import roleService from '../services/roleService'
import { useToastStore } from '@/stores/toastStore'

const props = defineProps({ role: Object })
const emit = defineEmits(['close', 'saved'])

const toast = useToastStore()

const loading = ref(false)
const permissionsOptions = ref([])

const form = ref({
  name: '',
  permissions: []
})

onMounted(async () => {
  const response = await roleService.permissions()
  permissionsOptions.value = response.data.data
})

watch(() => props.role, (val) => {
  if (!val) return

  form.value = {
    name: val.name,
    permissions: val.permissions.map(p => p.name)
  }
}, { immediate: true })

const handleSubmit = async () => {
  loading.value = true

  try {

    if (props.role) {
      await roleService.update(props.role.id, form.value)
      toast.show('Role atualizada com sucesso')
    } else {
      await roleService.store(form.value)
      toast.show('Role criada com sucesso')
    }

    emit('saved')
    emit('close')

  } catch {
    toast.show('Erro ao salvar role', 'error')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

    <div class="bg-white dark:bg-gray-800 w-full max-w-2xl rounded-2xl p-6 shadow-2xl">

      <h2 class="text-xl font-bold mb-6">
        {{ props.role ? 'Editar Role' : 'Nova Role' }}
      </h2>

      <div class="space-y-6">

        <input
          v-model="form.name"
          placeholder="Nome da Role"
          class="form-input w-full"
        />

        <select
          v-model="form.permissions"
          multiple
          class="form-input w-full h-40"
        >
          <option
            v-for="permission in permissionsOptions"
            :key="permission"
            :value="permission"
          >
            {{ permission }}
          </option>
        </select>

      </div>

      <div class="flex justify-end gap-4 mt-6">
        <button @click="$emit('close')" class="px-4 py-2 bg-gray-200 rounded-xl">
          Cancelar
        </button>

        <button
          @click="handleSubmit"
          :disabled="loading"
          class="px-6 py-2 bg-emerald-600 text-white rounded-xl"
        >
          {{ loading ? 'Salvando...' : 'Salvar' }}
        </button>
      </div>

    </div>
  </div>
</template>