<script setup lang="ts">
  interface Props {
    modelValue: string | number
    type?: 'text' | 'email' | 'password' | 'number'
    label?: string
    placeholder?: string
    error?: string
    disabled?: boolean
  }

  const props = withDefaults(defineProps<Props>(), {
    type: 'text',
    disabled: false,
  })

  interface Emits {
    (e: 'update:modelValue', value: string): void
  }

  const emit = defineEmits<Emits>()

  function handleInput(event: Event): void {
    const target = event.target as HTMLInputElement
    emit('update:modelValue', target.value)
  }
</script>

<template>
  <div class="space-y-1">
    <label v-if="label" class="block text-sm font-medium text-gray-700">
      {{ label }}
    </label>
    <input
      :type="type"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      class="w-full px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
      :class="[error ? 'border-red-500' : 'border-gray-300']"
      @input="handleInput"
    />
    <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
  </div>
</template>
