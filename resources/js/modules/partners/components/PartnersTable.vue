<script setup>
import PartnerCard from './PartnerCard.vue'
import { useAuthStore } from '@/stores/authStore'
import {
  PencilSquareIcon,
  TrashIcon
} from '@heroicons/vue/24/outline'

defineProps(['partners'])
const auth = useAuthStore()
</script>

<template>

  <!-- Desktop -->
  <div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
    <table class="min-w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
        <tr>
          <th class="px-6 py-4">ID</th>
          <th class="px-6 py-4">Nome</th>
          <th class="px-6 py-4">Telefone</th>
          <th class="px-6 py-4">Status</th>
          <th class="px-6 py-4 text-right">Actions</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
        <tr
          v-for="partner in partners"
          :key="partner.id"
          class="hover:bg-gray-50 dark:hover:bg-gray-700 transition"
        >
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ partner.id }}</td>
          <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
            {{ partner.name }}
          </td>
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
            {{ partner.phone }}
          </td>
          <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
              {{ partner.status }}
          </td>
          <td class="px-6 py-4 text-right flex justify-end gap-3">

            <button v-if="auth.hasPermission('partners.update')" @click="$emit('edit', partner)" class="text-emerald-600 hover:text-emerald-800">
              <PencilSquareIcon class="w-5 h-5" />
            </button>

           <button
              v-if="auth.hasPermission('partners.delete')"
              @click="$emit('delete', partner)"
              class="text-red-500 hover:text-red-700"
            >
              <TrashIcon class="w-5 h-5" />
            </button>

          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Mobile -->
  <div class="md:hidden space-y-4">
    <PartnerCard
      v-for="partner in partners"
      :key="partner.id"
      :partner="partner"
    />
  </div>

</template>