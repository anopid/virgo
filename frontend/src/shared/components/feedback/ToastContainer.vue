<script setup lang="ts">
  import { useToastStore } from '@/shared/stores/toastStore'

  const toastStore = useToastStore()

  function getToastClasses(type: string): string {
    switch (type) {
      case 'success':
        return 'bg-green-50 border-green-500 text-green-800'
      case 'error':
        return 'bg-red-50 border-red-500 text-red-800'
      case 'warning':
        return 'bg-yellow-50 border-yellow-500 text-yellow-800'
      case 'info':
        return 'bg-blue-50 border-blue-500 text-blue-800'
      default:
        return 'bg-gray-50 border-gray-500 text-gray-800'
    }
  }
</script>

<template>
  <div class="fixed top-4 right-4 z-50 space-y-2">
    <TransitionGroup name="toast">
      <div
        v-for="toast in toastStore.toasts"
        :key="toast.id"
        class="max-w-sm w-full border-l-4 rounded-lg shadow-lg p-4"
        :class="getToastClasses(toast.type)"
      >
        <div class="flex justify-between items-start">
          <div>
            <p class="font-medium">{{ toast.title }}</p>
            <p class="text-sm mt-1">{{ toast.message }}</p>
          </div>
          <button
            class="ml-4 text-gray-400 hover:text-gray-600"
            @click="toastStore.removeToast(toast.id)"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>
    </TransitionGroup>
  </div>
</template>

<style scoped>
  .toast-enter-active,
  .toast-leave-active {
    transition: all 0.3s ease;
  }

  .toast-enter-from,
  .toast-leave-to {
    opacity: 0;
    transform: translateX(100%);
  }
</style>
