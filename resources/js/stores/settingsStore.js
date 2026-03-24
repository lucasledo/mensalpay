import { defineStore } from 'pinia'
import api from '@/services/api'

export const useSettingsStore = defineStore('settings', {
  state: () => ({
    data: {},
    initialized: false
  }),

  actions: {
    async load() {
      if (this.initialized) return

      const { data } = await api.get('/api/settings/public')

      this.data = data.data
      this.initialized = true
    }
  },

  getters: {
    get: (state) => (key, defaultValue = []) => {
      return state.data[key] ?? defaultValue
    }
  }
})