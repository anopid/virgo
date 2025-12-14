<script setup lang="ts">
  import { computed } from 'vue'
  import { useAuthStore } from '@/domains/auth/stores/authStore'
  import AppButton from '@/shared/components/ui/AppButton.vue'

  const authStore = useAuthStore()

  const userName = computed(() => authStore.user?.name ?? '')

  async function handleLogout(): Promise<void> {
    await authStore.logout()
  }
</script>

<template>
  <header class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center">
          <h1 class="text-xl font-bold text-gray-900">Crypto Trading</h1>
        </div>

        <div v-if="authStore.isAuthenticated" class="flex items-center space-x-4">
          <span class="text-sm text-gray-600">{{ userName }}</span>
          <AppButton variant="secondary" size="sm" @click="handleLogout"> Logout </AppButton>
        </div>
      </div>
    </div>
  </header>
</template>
