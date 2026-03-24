<script setup>
import { ref, watch, onMounted } from 'vue'
import Multiselect from '@vueform/multiselect'
import '@vueform/multiselect/themes/default.css'
import api from '@/services/api'

const props = defineProps({
  modelValue: [String, Number],

  endpoint: {
    type: String,
    required: true
  },

  findEndpoint: String,

  label: {
    type: String,
    default: 'name'
  },

  valueProp: {
    type: String,
    default: 'id'
  },

  placeholder: {
    type: String,
    default: 'Buscar...'
  }
})

const emit = defineEmits(['update:modelValue'])

const options = ref([])
const loading = ref(false)

let debounce = null

/*
|--------------------------------------------------------------------------
| Buscar na API
|--------------------------------------------------------------------------
*/

const search = (query) => {

  clearTimeout(debounce)

  debounce = setTimeout(async () => {

    loading.value = true

    try {

      const res = await api.get(props.endpoint, {
        params: { search: query }
      })

      options.value = res.data

    } finally {
      loading.value = false
    }

  }, 300)

}

/*
|--------------------------------------------------------------------------
| Preload quando editar
|--------------------------------------------------------------------------
*/

const preload = async () => {

  if (!props.modelValue || !props.findEndpoint) return

  try {

    const res = await api.get(`${props.findEndpoint}/${props.modelValue}`)

    options.value = [res.data.data]

  } catch {
    console.warn('Erro ao carregar item selecionado')
  }

}

onMounted(preload)

/*
|--------------------------------------------------------------------------
| Emit update
|--------------------------------------------------------------------------
*/

const update = (value) => {
  emit('update:modelValue', value)
}

</script>

<template>

<Multiselect
:modelValue="modelValue"
@update:modelValue="update"

:options="options"

:searchable="true"
:loading="loading"

:label="label"
:valueProp="valueProp"
:trackBy="valueProp"

:filterResults="false"

:placeholder="placeholder"

@search-change="search"

class="multiselect-dark"
/>

</template>

<style>

.multiselect-dark {
  --ms-bg: white;
  --ms-border-color: #e5e7eb;
}

.dark .multiselect-dark {
  --ms-bg: #1f2937;
  --ms-border-color: #374151;
  --ms-color: #f9fafb;
}

.dark .multiselect-dropdown {
  background: #1f2937;
}

.dark .multiselect-option.is-pointed {
  background: #374151;
}

</style>