<script setup lang="ts">
  import { ref, computed, watch } from 'vue'
  import { useOrdersStore } from '../stores/ordersStore'
  import { useOrderbookStore } from '../stores/orderbookStore'
  import { useWalletStore } from '@/domains/wallet/stores/walletStore'
  import { useToast } from '@/shared/composables/useToast'
  import AppButton from '@/shared/components/ui/AppButton.vue'
  import AppInput from '@/shared/components/ui/AppInput.vue'
  import AppSelect from '@/shared/components/ui/AppSelect.vue'
  import AppCard from '@/shared/components/ui/AppCard.vue'
  import { multiply } from '@/shared/utils/decimal'
  import { formatUSD } from '@/shared/utils/formatters'
  import type { OrderSide } from '../types/order.types'

  const ordersStore = useOrdersStore()
  const orderbookStore = useOrderbookStore()
  const walletStore = useWalletStore()
  const { showSuccess, showError } = useToast()

  const side = ref<OrderSide>('buy')
  const price = ref('')
  const amount = ref('')
  const error = ref<string | null>(null)

  const symbolOptions = [
    { value: 'BTC', label: 'BTC' },
    { value: 'ETH', label: 'ETH' },
  ]

  const total = computed((): string => {
    const p = parseFloat(price.value) || 0
    const a = parseFloat(amount.value) || 0
    return (p * a).toFixed(2)
  })

  const canSubmit = computed((): boolean => {
    if (!price.value || !amount.value) return false
    const p = parseFloat(price.value)
    const a = parseFloat(amount.value)
    if (p <= 0 || a <= 0) return false

    const totalValue = parseFloat(total.value)

    if (side.value === 'buy') {
      return parseFloat(walletStore.usdBalance) >= totalValue
    }
    const available = walletStore.availableBalance(orderbookStore.selectedSymbol)
    return parseFloat(available) >= a
  })

  async function handleSubmit(): Promise<void> {
    if (!canSubmit.value) return

    error.value = null
    try {
      await ordersStore.placeOrder({
        symbol: orderbookStore.selectedSymbol,
        side: side.value,
        price: price.value,
        amount: amount.value,
      })
      showSuccess('Order Placed', `${side.value.toUpperCase()} ${amount.value} ${orderbookStore.selectedSymbol} @ $${price.value}`)
      reset()
      await walletStore.fetchWallet()
    } catch (e: unknown) {
      const err = e as { response?: { data?: { message?: string } } }
      error.value = err.response?.data?.message || 'Failed to place order'
      showError('Order Failed', error.value)
    }
  }

  function reset(): void {
    price.value = ''
    amount.value = ''
    error.value = null
  }

  watch(() => orderbookStore.selectedSymbol, () => {
    reset()
  })
</script>

<template>
  <AppCard title="Place Order">
    <form class="space-y-4" @submit.prevent="handleSubmit">
      <div v-if="error" class="p-3 bg-red-50 border border-red-200 rounded-lg">
        <p class="text-sm text-red-600">{{ error }}</p>
      </div>

      <AppSelect
        :model-value="orderbookStore.selectedSymbol"
        :options="symbolOptions"
        label="Symbol"
        @update:model-value="orderbookStore.setSymbol($event)"
      />

      <div class="flex gap-2">
        <button
          type="button"
          class="flex-1 py-2 px-4 rounded-lg font-medium transition-colors"
          :class="[
            side === 'buy'
              ? 'bg-green-600 text-white'
              : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
          ]"
          @click="side = 'buy'"
        >
          Buy
        </button>
        <button
          type="button"
          class="flex-1 py-2 px-4 rounded-lg font-medium transition-colors"
          :class="[
            side === 'sell'
              ? 'bg-red-600 text-white'
              : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
          ]"
          @click="side = 'sell'"
        >
          Sell
        </button>
      </div>

      <AppInput v-model="price" type="number" label="Price (USD)" placeholder="0.00" />

      <AppInput
        v-model="amount"
        type="number"
        :label="`Amount (${orderbookStore.selectedSymbol})`"
        placeholder="0.00000000"
      />

      <div class="p-3 bg-gray-50 rounded-lg">
        <div class="flex justify-between text-sm">
          <span class="text-gray-500">Total:</span>
          <span class="font-medium">{{ formatUSD(total) }}</span>
        </div>
        <div class="flex justify-between text-sm mt-1">
          <span class="text-gray-500">Available:</span>
          <span class="font-medium">
            {{
              side === 'buy'
                ? formatUSD(walletStore.usdBalance)
                : `${walletStore.availableBalance(orderbookStore.selectedSymbol)} ${orderbookStore.selectedSymbol}`
            }}
          </span>
        </div>
      </div>

      <AppButton
        type="submit"
        class="w-full"
        :variant="side === 'buy' ? 'buy' : 'sell'"
        :loading="ordersStore.submitting"
        :disabled="!canSubmit"
      >
        {{ side === 'buy' ? 'Buy' : 'Sell' }} {{ orderbookStore.selectedSymbol }}
      </AppButton>
    </form>
  </AppCard>
</template>
