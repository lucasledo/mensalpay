<script setup>
import { useSettingsStore } from '@/stores/settingsStore'

defineProps(['search', 'status', 'degree'])
defineEmits(['update:search', 'update:status', 'update:degree'])

const settings = useSettingsStore()

</script>

<template>
  <div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow mb-6 flex flex-col md:flex-row gap-4">

    <input
      type="text"
      placeholder="Procurar por Nome, Telefone ou CPF ..."
      class="flex-1 px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
      :value="search"
      @input="$emit('update:search', $event.target.value)"
    />

    <select
      class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
      :value="status"
      @change="$emit('update:status', $event.target.value)"
    >
      <option value="">Todos os Status</option>
       <option
          v-for="s in settings.get('status')"
          :key="s"
          :value="s"
        >
          {{ s }}
        </option>
    </select>

    <select
      class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-emerald-500 outline-none"
      :value="degree"
      @change="$emit('update:degree', $event.target.value)"
    >
      <option value="">Todos os Graus</option>
       <option
          v-for="s in settings.get('degree')"
          :key="s"
          :value="s"
        >
          {{ s }}
        </option>
    </select>

  </div>
</template>