<script setup>
import {
  PencilSquareIcon,
  TrashIcon
} from '@heroicons/vue/24/outline'

defineProps(['partner'])
</script>

<template>
  <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl shadow space-y-3">

    <div class="flex justify-between">
      <h2 class="font-semibold text-gray-800 dark:text-gray-100">
        {{ partner.name }}
      </h2>
      <span class="text-sm text-gray-500">
        #{{ partner.id }}
      </span>
    </div>

    <p class="text-sm text-gray-600 dark:text-gray-300">
      {{ partner.phone }}
    </p>

    <div class="flex justify-between items-center">
      <span
        :class="partner.status === 'Active'
          ? 'bg-emerald-100 text-emerald-600'
          : 'bg-red-100 text-red-600'"
        class="px-3 py-1 rounded-full text-xs font-semibold"
      >
        {{ partner.status }}
      </span>

      <div class="flex gap-3">
        <PencilSquareIcon class="w-5 h-5 text-emerald-600" />
        <TrashIcon class="w-5 h-5 text-red-500" />
      </div>
    </div>

  </div>
</template>