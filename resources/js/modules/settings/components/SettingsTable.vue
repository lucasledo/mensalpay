<script setup>
import { PencilSquareIcon, TrashIcon } from '@heroicons/vue/24/outline'
import settingService from '../services/settingService'

defineProps(['settings'])
const emit = defineEmits(['edit', 'refresh'])

const handleDelete = async (id) => {
  if (!confirm('Are you sure you want to delete this setting?')) return

  await settingService.delete(id)
  emit('refresh')
}
</script>

<template>
  <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">

    <table class="min-w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
        <tr>
          <th class="px-6 py-4">Key</th>
          <th class="px-6 py-4">Type</th>
          <th class="px-6 py-4">Value</th>
          <th class="px-6 py-4 text-right">Actions</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        <tr
          v-for="setting in settings"
          :key="setting.id"
          class="hover:bg-gray-50 dark:hover:bg-gray-700 transition"
        >
          <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
            {{ setting.key }}
          </td>

          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
            {{ setting.type }}
          </td>

          <td class="px-6 py-4 text-gray-600 dark:text-gray-300 text-sm max-w-xs truncate">
            {{ setting.value }}
          </td>

          <td class="px-6 py-4 text-right flex justify-end gap-3">
            <button
              @click="$emit('edit', setting)"
              class="text-emerald-600 hover:text-emerald-800"
            >
              <PencilSquareIcon class="w-5 h-5" />
            </button>

            <button
              @click="handleDelete(setting.id)"
              class="text-red-500 hover:text-red-700"
            >
              <TrashIcon class="w-5 h-5" />
            </button>
          </td>
        </tr>
      </tbody>
    </table>

  </div>
</template>