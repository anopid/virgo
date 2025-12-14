import { useToastStore, type Toast } from '@/shared/stores/toastStore'

export function useToast() {
  const store = useToastStore()

  function showToast(options: Omit<Toast, 'id'>): void {
    store.addToast(options)
  }

  function showSuccess(title: string, message: string): void {
    showToast({ type: 'success', title, message })
  }

  function showError(title: string, message: string): void {
    showToast({ type: 'error', title, message })
  }

  function showWarning(title: string, message: string): void {
    showToast({ type: 'warning', title, message })
  }

  function showInfo(title: string, message: string): void {
    showToast({ type: 'info', title, message })
  }

  return { showToast, showSuccess, showError, showWarning, showInfo }
}
