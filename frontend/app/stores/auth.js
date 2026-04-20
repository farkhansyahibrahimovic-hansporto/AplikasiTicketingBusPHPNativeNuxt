import { defineStore } from 'pinia'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null
  }),

  actions: {
    async login(email, password) {
      const config = useRuntimeConfig()
      const res = await $fetch(`${config.public.apiBase}/auth/login.php`, {
        method: 'POST',
        body: { email, password },
        credentials: 'include'
      })
      this.user = res.user
    },

    async logout() {
      const config = useRuntimeConfig()
      await $fetch(`${config.public.apiBase}/auth/logout.php`, {
        credentials: 'include'
      })
      this.user = null
    }
  }
})
