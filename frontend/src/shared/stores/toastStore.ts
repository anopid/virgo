import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Toast {
  id: number
  type: 'success' | 'error' | 'warning' | 'info'
  title: string
  message: string
  duration?: number
}

export const useToastStore = defineStore('toast', () => {
  const toasts = ref<Toast[]>([])
  let nextId = 0

  function addToast(toast: Omit<Toast, 'id'>): void {
    const id = nextId++
    toasts.value.push({ ...toast, id })

    setTimeout(
      () => {
        removeToast(id)
      },
      toast.duration ?? 5000
    )
  }

  function removeToast(id: number): void {
    const index = toasts.value.findIndex((t) => t.id === id)
    if (index !== -1) {
      toasts.value.splice(index, 1)
    }
  }

  return { toasts, addToast, removeToast }
})
