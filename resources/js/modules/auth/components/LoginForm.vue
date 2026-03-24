<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const email = ref('')
const password = ref('')
const error = ref(null)

const router = useRouter()
const auth = useAuthStore()

onMounted(async () => {
  await auth.fetchUser()

  if (auth.isAuthenticated) {
    router.push('/')
  }
})

const handleLogin = async () => {
  error.value = null

  try {
    await auth.login({
      email: email.value,
      password: password.value
    })

    router.push('/')

  } catch (err) {
    error.value = 'Credenciais inválidas.'
  }
}
</script>

<template>
  <form @submit.prevent="handleLogin" class="space-y-6">

    <div>
      <label class="block text-sm font-semibold text-gray-600 mb-2">
        Email
      </label>
      <input
        v-model="email"
        type="email"
        required
        class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
      />
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-600 mb-2">
        Senha
      </label>
      <input
        v-model="password"
        type="password"
        required
        class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
      />
    </div>

    <div v-if="error" class="text-sm text-red-500">
      {{ error }}
    </div>

    <button
      type="submit"
      :disabled="loading"
      class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl transition duration-200 shadow-md hover:shadow-lg"
    >
      {{ loading ? 'Entrando...' : 'Entrar' }}
    </button>

  </form>
</template>