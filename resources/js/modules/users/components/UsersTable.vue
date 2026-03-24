<script setup>
import { useAuthStore } from '@/stores/authStore'
import { PencilSquareIcon, TrashIcon } from '@heroicons/vue/24/outline'

defineProps(['users'])
const emit = defineEmits(['edit', 'delete'])

const auth = useAuthStore()
</script>

<template>
  <div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
    <table class="min-w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
        <tr>
          <th class="px-6 py-5">ID</th>
          <th class="px-6 py-4">Name</th>
          <th class="px-6 py-4">Email</th>
          <th class="px-6 py-4">Roles</th>
          <th class="px-6 py-4 text-right">Actions</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition" v-for="user in users" :key="user.id">

          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ user.id }}</td>
          <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">{{ user.name }}</td>
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ user.email }}</td>
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ user.roles.map(r => r.name).join(', ') }}</td>

          <td class="px-6 py-4 text-right space-x-3">

            <button
              v-if="auth.hasPermission('users.update')"
              @click="$emit('edit', user)"
              class="text-emerald-600"
            >
              <PencilSquareIcon class="w-5 h-5" />
            </button>

            <button
              v-if="auth.hasPermission('users.delete')"
              @click="$emit('delete', user)"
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