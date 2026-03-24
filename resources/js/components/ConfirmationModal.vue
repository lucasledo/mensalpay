<script setup>
defineProps({
  show: Boolean,
  title: {
    type: String,
    default: 'Confirm action'
  },
  message: {
    type: String,
    default: 'Are you sure?'
  },
  confirmText: {
    type: String,
    default: 'Confirm'
  },
  cancelText: {
    type: String,
    default: 'Cancel'
  },
  loading: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['confirm', 'cancel'])
</script>

<template>
  <div
    v-if="show"
    class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
  >
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md">

      <!-- Header -->
      <div class="px-6 pt-6">
        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100">
          {{ title }}
        </h2>
      </div>

      <!-- Body -->
      <div class="px-6 py-4 text-gray-600 dark:text-gray-300">
        {{ message }}
      </div>

      <!-- Footer -->
      <div class="flex justify-end gap-3 px-6 pb-6">
        <button
          @click="$emit('cancel')"
          class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700"
        >
          {{ cancelText }}
        </button>

        <button
          @click="$emit('confirm')"
          :disabled="loading"
          class="px-4 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white disabled:opacity-50"
        >
          {{ loading ? 'Processing...' : confirmText }}
        </button>
      </div>

    </div>
  </div>
</template>