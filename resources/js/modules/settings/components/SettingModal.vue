<script setup>
import { ref, watch } from 'vue'
import settingService from '../services/settingService'

const props = defineProps({
  setting: Object
})

const emit = defineEmits(['close', 'saved'])

const form = ref({
  key: '',
  type: 'string',
  value: '',
  group: ''
})

const jsonValue = ref('')

watch(() => props.setting, (newVal) => {
  if (newVal) {
    form.value = { ...newVal }

    if (newVal.type === 'array' || newVal.type === 'json') {
      jsonValue.value = JSON.stringify(newVal.value, null, 2)
    }
  }
}, { immediate: true })

const handleSave = async () => {

  let payload = { ...form.value }

  if (payload.type === 'array' || payload.type === 'json') {
    try {
      payload.value = JSON.parse(jsonValue.value)
    } catch {
      alert('Invalid JSON format')
      return
    }
  }

  if (props.setting) {
    await settingService.update(props.setting.id, payload)
  } else {
    await settingService.store(payload)
  }

  emit('saved')
  emit('close')
}
</script>

<template>
  <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

    <div class="bg-white dark:bg-gray-800 w-full max-w-2xl rounded-3xl shadow-2xl">

      <!-- Header -->
      <div class="flex justify-between items-center p-6 border-b dark:border-gray-700">
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
          {{ setting ? 'Edit Setting' : 'New Setting' }}
        </h2>

        <button @click="$emit('close')" class="text-gray-500 hover:text-red-500">
          ✕
        </button>
      </div>

      <!-- Body -->
      <div class="p-6 space-y-6">

        <div>
          <label class="form-label">Key</label>
          <input v-model="form.key" class="form-input" />
        </div>

        <div>
          <label class="form-label">Type</label>
          <select v-model="form.type" class="form-input">
            <option value="string">String</option>
            <option value="number">Number</option>
            <option value="boolean">Boolean</option>
            <option value="array">Array</option>
            <option value="json">JSON</option>
          </select>
        </div>

        <div v-if="form.type === 'string'">
          <label class="form-label">Value</label>
          <input v-model="form.value" class="form-input" />
        </div>

        <div v-else-if="form.type === 'number'">
          <label class="form-label">Value</label>
          <input type="number" v-model="form.value" class="form-input" />
        </div>

        <div v-else-if="form.type === 'boolean'">
          <label class="form-label">Value</label>
          <input type="checkbox" v-model="form.value" />
        </div>

        <div v-else-if="form.type === 'array' || form.type === 'json'">
          <label class="form-label">Value (JSON format)</label>
          <textarea
            v-model="jsonValue"
            rows="5"
            class="form-input font-mono text-sm"
          ></textarea>
        </div>

      </div>

      <!-- Footer -->
      <div class="flex justify-end gap-4 p-6 border-t dark:border-gray-700">
        <button
          @click="$emit('close')"
          class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700"
        >
          Cancel
        </button>

        <button
          @click="handleSave"
          class="px-6 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow"
        >
          Save
        </button>
      </div>

    </div>
  </div>
</template>