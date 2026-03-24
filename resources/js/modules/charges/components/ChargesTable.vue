<script setup>
import { PencilSquareIcon, TrashIcon } from '@heroicons/vue/24/outline'
import { appHelper } from '@/helpers/appHelper'
import { useAuthStore } from '@/stores/authStore'

defineProps(['charges'])
const emit = defineEmits(['edit','delete'])
const auth = useAuthStore()

const moneyConfig = {
  prefix: 'R$ ',
  thousands: '.',
  decimal: ',',
  precision: 2,
  masked: false
}
</script>

<template>
 <div class="hidden md:block bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
    <table class="min-w-full text-left">
      <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-sm">
            <tr>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Sócio</th>
                <th class="px-6 py-4">Título</th>
                <th class="px-6 py-4">Valor</th>
                <th class="px-6 py-4">Tipo</th>
                <th class="px-6 py-4 text-right">Ações</th>
            </tr>
        </thead>
        <tbody>
            <tr
                v-for="charge in charges"
                :key="charge.id"
            >
                 <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ charge.id }}</td>

                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                    {{ charge.partner.name }}
                </td>

                <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100">
                    {{ charge.title }}
                </td>

                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                    {{ appHelper.formatCurrency(charge.value) }}
                </td>

                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                    {{ charge.type }}
                </td>

                <td class="px-6 py-4 text-right space-x-3">
                    <button
                    v-if="auth.hasPermission('charges.update')"
                    @click="$emit('edit', charge)"
                    class="text-emerald-600"
                    >
                        <PencilSquareIcon class="w-5 h-5"/>
                    </button>

                    <button
                    v-if="auth.hasPermission('charges.delete')"
                    @click="$emit('delete', charge)"
                    class="text-red-500"
                    >
                        <TrashIcon class="w-5 h-5"/>
                    </button>
                </td>

            </tr>
        </tbody>

        </table>
    </div>
</template>