import { defineStore } from 'pinia'
import authService from '../modules/auth/services/authService'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    loading: false,
    initialized: false,
    permissions: [],
  }),

  getters: {
    isAuthenticated: (state) => !!state.user,
    hasPermission: (state) => (permission) => {
      return state.permissions.includes(permission)
    }
  },

  actions: {

    async fetchUser() {
     try {
        const { data } = await authService.user()
        this.user = data
        this.permissions = data.permissions || []
      } catch {
        this.user = null
      } finally {
        this.initialized = true
      }
    },

    async login(credentials) {
      this.loading = true

      try {
        await authService.login(credentials)
        await this.fetchUser()
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        await authService.logout()
      } catch {}

      this.user = null
      this.initialized = true
    }

  }
})