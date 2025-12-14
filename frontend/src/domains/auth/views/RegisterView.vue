<script setup lang="ts">
  import { onMounted } from 'vue'
  import { useAuthStore } from '../stores/authStore'
  import RegisterForm from '../components/RegisterForm.vue'
  import AppCard from '@/shared/components/ui/AppCard.vue'

  const authStore = useAuthStore()

  onMounted(() => {
    authStore.clearError()
  })
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Crypto Trading</h1>
        <p class="mt-2 text-gray-600">Create a new account</p>
      </div>

      <AppCard>
        <RegisterForm />
      </AppCard>
    </div>
  </div>
</template>
