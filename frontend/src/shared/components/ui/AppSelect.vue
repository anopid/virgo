<script setup lang="ts">
  interface Option {
    value: string | number
    label: string
  }

  interface Props {
    modelValue: string | number
    options: Option[]
    label?: string
    placeholder?: string
    error?: string
    disabled?: boolean
  }

  withDefaults(defineProps<Props>(), {
    disabled: false,
  })

  interface Emits {
    (e: 'update:modelValue', value: string): void
  }

  const emit = defineEmits<Emits>()

  function handleChange(event: Event): void {
    const target = event.target as HTMLSelectElement
    emit('update:modelValue', target.value)
  }
</script>

<template>
  <div class="space-y-1">
    <label v-if="label" class="block text-sm font-medium text-gray-700">
      {{ label }}
    </label>
    <select
      :value="modelValue"
      :disabled="disabled"
      class="w-full px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
      :class="[error ? 'border-red-500' : 'border-gray-300']"
      @change="handleChange"
    >
      <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
      <option v-for="option in options" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>
    <p v-if="error" class="text-sm text-red-600">{{ error }}</p>
  </div>
</template>
