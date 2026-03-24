import { defineStore } from 'pinia'

let id = 0

export const useToastStore = defineStore('toast', {
  state: () => ({
    toasts: []
  }),

  actions: {

    show(message, type = 'success', timeout = 3000) {
      const toast = {
        id: id++,
        message,
        type
      }

      this.toasts.push(toast)

      setTimeout(() => {
        this.remove(toast.id)
      }, timeout)
    },

    remove(toastId) {
      this.toasts = this.toasts.filter(t => t.id !== toastId)
    }

  }
})