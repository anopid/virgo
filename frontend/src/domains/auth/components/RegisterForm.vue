<script setup lang="ts">
  import { ref } from 'vue'
  import { useAuthStore } from '../stores/authStore'
  import AppButton from '@/shared/components/ui/AppButton.vue'
  import AppInput from '@/shared/components/ui/AppInput.vue'

  const authStore = useAuthStore()

  const name = ref('')
  const email = ref('')
  const password = ref('')
  const passwordConfirmation = ref('')

  async function handleSubmit(): Promise<void> {
    await authStore.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })
  }
</script>

<template>
  <form class="space-y-4" @submit.prevent="handleSubmit">
    <div v-if="authStore.error" class="p-3 bg-red-50 border border-red-200 rounded-lg">
      <p class="text-sm text-red-600">{{ authStore.error }}</p>
    </div>

    <AppInput v-model="name" type="text" label="Name" placeholder="Enter your name" />

    <AppInput v-model="email" type="email" label="Email" placeholder="Enter your email" />

    <AppInput
      v-model="password"
      type="password"
      label="Password"
      placeholder="Enter your password"
    />

    <AppInput
      v-model="passwordConfirmation"
      type="password"
      label="Confirm Password"
      placeholder="Confirm your password"
    />

    <AppButton type="submit" class="w-full" :loading="authStore.loading"> Sign Up </AppButton>

    <p class="text-center text-sm text-gray-600">
      Already have an account?
      <router-link to="/login" class="text-primary-600 hover:text-primary-500 font-medium">
        Sign in
      </router-link>
    </p>
  </form>
</template>
