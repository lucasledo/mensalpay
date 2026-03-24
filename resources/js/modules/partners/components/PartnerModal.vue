<script setup>
import { ref, watch, onMounted } from 'vue'
import { useSettingsStore } from '@/stores/settingsStore'
import partnerService from '../services/partnerService'
import { useToastStore } from '@/stores/toastStore'
import SearchSelect from '../../../components/ui/SearchSelect.vue'

const settings = useSettingsStore()
const toast = useToastStore()
const partnerOptions = ref([])
const partnerLabel = settings.get('partner', 'Sócio')

onMounted(async () => {
  const { data } = await partnerService.options()
  partnerOptions.value = data
})

const props = defineProps({
  partner: Object
})

const emit = defineEmits(['close'])

const loading = ref(false)
const errors = ref({})

const form = ref({
  name: '',
  degree: '',
  phone: '',
  email: '',
  document: '',
  date_of_birth: '',
  address: '',
  partner_id: '',
  status: '',
})

watch(() => props.partner, (newVal) => {
  if (newVal) {
    form.value = { ...newVal }
  }
}, { immediate: true })


const handleSubmit = async () => {
  loading.value = true
  errors.value = {}

  try {

    if (props.partner) {
      await partnerService.update(props.partner.id, form.value)
      toast.show(`${partnerLabel} atualizado com sucesso`, 'success')
    } else {
      await partnerService.store(form.value)
      toast.show(`${partnerLabel} criado com sucesso`, 'success')
    }

    emit('saved')
    emit('close')

  } catch (error) {

    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    } else {
      toast.show('Erro ao salvar', 'error')
    }

  } finally {
    loading.value = false
  }
}
</script>

<template>
  <!-- Overlay -->
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

    <!-- Modal -->
    <div class="bg-white dark:bg-gray-800 w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden">

      <!-- Header -->
      <div class="flex justify-between items-center p-6 border-b dark:border-gray-700">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
          {{ partner ? 'Editar ' + settings.get('partner') : 'Novo ' + settings.get('partner') }}
        </h2>

        <button @click="emit('close')" class="text-gray-500 hover:text-red-500">
          ✕
        </button>
      </div>

      <!-- Body -->
      <div class="p-6 max-h-[70vh] overflow-y-auto">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

          <div>
            <label class="form-label">Nome</label>
            <input v-model="form.name" class="form-input" />
             <p v-if="errors.name" class="text-sm text-red-500 mt-1">
              {{ errors.name[0] }}
            </p>
          </div>

          <div>
            <label class="form-label">Grau</label>
            <select v-model="form.degree" class="form-input">
              <option value="" disabled>Selecione</option>
              <option
                v-for="s in settings.get('degree')"
                :key="s"
                :value="s"
              >
                {{ s }}
              </option>
            </select>
            <p v-if="errors.degree" class="text-sm text-red-500 mt-1">
              {{ errors.degree[0] }}
            </p>
          </div>

          <div>
            <label class="form-label">Telefone</label>
            <input v-maska="'(##) #####-####'" v-model="form.phone" class="form-input" />
              <p v-if="errors.phone" class="text-sm text-red-500 mt-1">
                {{ errors.phone[0] }}
              </p>
          </div>

          <div>
            <label class="form-label">Email</label>
            <input v-model="form.email" type="email" class="form-input" />
              <p v-if="errors.email" class="text-sm text-red-500 mt-1">
                {{ errors.email[0] }}
              </p>
          </div>

          <div>
            <label class="form-label">CPF</label>
            <input v-model="form.document" v-maska="'###.###.###-##'" class="form-input" />
              <p v-if="errors.document" class="text-sm text-red-500 mt-1">
                {{ errors.document[0] }}
              </p>
          </div>

          <div>
            <label class="form-label">Data de Nascimento</label>
            <input v-model="form.date_of_birth" type="date" class="form-input" />
              <p v-if="errors.date_of_birth" class="text-sm text-red-500 mt-1">
                {{ errors.date_of_birth[0] }}
              </p>
          </div>

          <div class="md:col-span-2">
            <label class="form-label">Endereço</label>
            <input v-model="form.address" class="form-input" />
              <p v-if="errors.address" class="text-sm text-red-500 mt-1">
                {{ errors.address[0] }}
              </p>
          </div>

          <div>
            <label class="form-label">Responsável Financeiro</label>
             <SearchSelect
                  v-model="form.partner_id"
                  endpoint="/api/partners/search"
                  label="name"
                  findEndpoint="/api/partners"
                  placeholder="Buscar sócio..."
              />
              <p v-if="errors.partner_id" class="text-sm text-red-500 mt-1">
                {{ errors.partner_id[0] }}
              </p>
          </div>

          <div>
            <label class="form-label">Status</label>
            <select v-model="form.status" class="form-input">
              <option value="" disabled>Selecione</option>
              <option
                v-for="s in settings.get('status')"
                :key="s"
                :value="s"
              >
                {{ s }}
              </option>
            </select>
              <p v-if="errors.status" class="text-sm text-red-500 mt-1">
                {{ errors.status[0] }}
              </p>
          </div>

        </div>

      </div>

      <!-- Footer -->
      <div class="flex justify-end gap-4 p-6 border-t dark:border-gray-700">
        <button
          @click="emit('close')"
          class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700"
        >
          Cancelar
        </button>

        <button
          @click="handleSubmit"
          :disabled="loading"
          class="px-6 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow disabled:opacity-50"
        >
          {{ loading ? 'Salvando...' : 'Salvar' }}
        </button>
      </div>

    </div>
  </div>
</template>