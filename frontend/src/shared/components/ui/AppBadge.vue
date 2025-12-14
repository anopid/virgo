<script setup lang="ts">
  interface Props {
    variant?: 'blue' | 'green' | 'red' | 'gray' | 'yellow'
    size?: 'sm' | 'md'
  }

  withDefaults(defineProps<Props>(), {
    variant: 'gray',
    size: 'sm',
  })
</script>

<template>
  <span
    class="inline-flex items-center font-medium rounded-full"
    :class="[
      {
        'bg-blue-100 text-blue-800': variant === 'blue',
        'bg-green-100 text-green-800': variant === 'green',
        'bg-red-100 text-red-800': variant === 'red',
        'bg-gray-100 text-gray-800': variant === 'gray',
        'bg-yellow-100 text-yellow-800': variant === 'yellow',
      },
      {
        'px-2 py-0.5 text-xs': size === 'sm',
        'px-2.5 py-1 text-sm': size === 'md',
      },
    ]"
  >
    <slot />
  </span>
</template>
