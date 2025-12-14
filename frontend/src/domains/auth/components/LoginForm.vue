<script setup lang="ts">
  import { ref } from 'vue'
  import { useAuthStore } from '../stores/authStore'
  import AppButton from '@/shared/components/ui/AppButton.vue'
  import AppInput from '@/shared/components/ui/AppInput.vue'

  const authStore = useAuthStore()

  const email = ref('')
  const password = ref('')

  async function handleSubmit(): Promise<void> {
    await authStore.login({
      email: email.value,
      password: password.value,
    })
  }
</script>

<template>
  <form class="space-y-4" @submit.prevent="handleSubmit">
    <div v-if="authStore.error" class="p-3 bg-red-50 border border-red-200 rounded-lg">
      <p class="text-sm text-red-600">{{ authStore.error }}</p>
    </div>

    <AppInput v-model="email" type="email" label="Email" placeholder="Enter your email" />

    <AppInput
      v-model="password"
      type="password"
      label="Password"
      placeholder="Enter your password"
    />

    <AppButton type="submit" class="w-full" :loading="authStore.loading"> Sign In </AppButton>

    <p class="text-center text-sm text-gray-600">
      Don't have an account?
      <router-link to="/register" class="text-primary-600 hover:text-primary-500 font-medium">
        Sign up
      </router-link>
    </p>
  </form>
</template>
