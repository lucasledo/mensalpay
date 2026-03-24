<script setup>
import { useSettingsStore } from '@/stores/settingsStore'

defineProps(['search', 'type'])
defineEmits(['update:search', 'update:type'])

const settings = useSettingsStore()

</script>

<template>
  <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow mb-6 flex flex-col md:flex-row gap-4">

    <input
      type="text"
      placeholder="Procurar por Nome, Título"
      class="flex-1 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
      :value="search"
      @input="$emit('update:search', $event.target.value)"
    />

    <select
      class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
      :value="type"
      @change="$emit('update:type', $event.target.value)"
    >
      <option value="">Todos os Tipos</option>
       <option
          v-for="s in settings.get('charge.type')"
          :key="s"
          :value="s"
        >
          {{ s }}
        </option>
    </select>
  </div>
</template>