<script setup>
defineProps(['currentPage', 'totalPages'])
defineEmits(['changePage'])
</script>

<template>
  <div class="flex justify-center mt-6 gap-2">

    <button
      :disabled="currentPage === 1"
      @click="$emit('changePage', currentPage - 1)"
      class="px-3 py-1 rounded-lg bg-gray-200 dark:bg-gray-700 disabled:opacity-50"
    >
      Anterior
    </button>

    <span class="px-4 py-1 text-gray-600 dark:text-gray-300">
      Página {{ currentPage }} of {{ totalPages }}
    </span>

    <button
      :disabled="currentPage === totalPages"
      @click="$emit('changePage', currentPage + 1)"
      class="px-3 py-1 rounded-lg bg-gray-200 dark:bg-gray-700 disabled:opacity-50"
    >
      Próxima
    </button>

  </div>
</template>