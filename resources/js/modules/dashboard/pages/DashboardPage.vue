<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
</script>

<template>
  <AppLayout>

    <h1 class="text-3xl font-bold text-gray-800 mb-8">
      Dashboard
    </h1>

    <div class="grid grid-cols-3 gap-6">

      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-500 text-sm">Total Sócios</p>
        <h2 class="text-2xl font-bold mt-2">128</h2>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-500 text-sm">Receita Mensal</p>
        <h2 class="text-2xl font-bold mt-2 text-emerald-600">
          R$ 18.400
        </h2>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-md">
        <p class="text-gray-500 text-sm">Inadimplentes</p>
        <h2 class="text-2xl font-bold mt-2 text-red-500">
          7
        </h2>
      </div>

    </div>

  </AppLayout>
</template>