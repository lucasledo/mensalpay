<script setup>
import LoginForm from '../components/LoginForm.vue'
import logo from '@/assets/logo-mensalpay.png'
</script>

<template>
  <div class="flex h-screen bg-gray-100">

    <!-- LADO ESQUERDO -->
    <div class="hidden lg:flex w-1/2 relative items-center justify-center overflow-hidden">

      <div class="absolute inset-0 bg-gradient-to-br from-emerald-600 to-green-800"></div>

      <div class="relative z-10 text-white max-w-md px-12">
        
        <h1 class="text-5xl font-bold leading-tight mb-6">
            MensalPay
        </h1>

        <h1 class="text-4xl font-bold leading-tight mb-6">
          Gestão inteligente
          <span class="block text-emerald-200">de mensalidades</span>
        </h1>

        <p class="text-lg text-emerald-100">
          Controle total dos seus sócios com uma plataforma moderna,
          rápida e eficiente.
        </p>
      </div>
    </div>

    <!-- LADO DIREITO -->
    <div class="flex w-full lg:w-1/2 items-center justify-center px-6">

      <div class="w-full max-w-md bg-white p-10 rounded-3xl shadow-2xl">

        <h2 class="text-3xl font-bold text-gray-800 mb-8">
          Entrar
        </h2>

        <LoginForm />

      </div>

    </div>

  </div>
</template>