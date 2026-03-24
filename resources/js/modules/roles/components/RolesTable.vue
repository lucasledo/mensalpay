<script setup>
import { useAuthStore } from '@/stores/authStore'
import { PencilSquareIcon, TrashIcon } from '@heroicons/vue/24/outline'

defineProps(['roles'])
const emit = defineEmits(['edit', 'delete'])
const auth = useAuthStore()
</script>

<template>
  <div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
    <table class="min-w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
        <tr>
          <th class="px-6 py-4">ID</th>
          <th class="px-6 py-4">Nome</th>
          <th class="px-6 py-4 text-right">Ações</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="role in roles" :key="role.id">
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ role.id }}</td>
           <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
            {{ role.name }}
          </td>

          <td class="px-6 py-4 text-right space-x-3">

            <button
              v-if="auth.hasPermission('roles.update')"
              @click="$emit('edit', role)"
              class="text-emerald-600"
            >
              <PencilSquareIcon class="w-5 h-5" />
            </button>

            <button
              v-if="auth.hasPermission('roles.delete')"
              @click="$emit('delete', role)"
              class="text-red-500"
            >
              <TrashIcon class="w-5 h-5" />
            </button>

          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>