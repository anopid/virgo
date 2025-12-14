<script setup lang="ts">
  import { onMounted } from 'vue'
  import { useOrderbookStore } from '../stores/orderbookStore'
  import AppCard from '@/shared/components/ui/AppCard.vue'
  import AppSpinner from '@/shared/components/ui/AppSpinner.vue'
  import { formatPrice, formatCrypto } from '@/shared/utils/formatters'

  const orderbookStore = useOrderbookStore()

  onMounted(async () => {
    if (!orderbookStore.orderbook) {
      await orderbookStore.fetchOrderbook()
    }
  })
</script>

<template>
  <AppCard title="Order Book">
    <div v-if="orderbookStore.loading" class="flex justify-center py-8">
      <AppSpinner />
    </div>

    <div v-else class="space-y-2">
      <!-- Spread -->
      <div v-if="orderbookStore.spread" class="text-center py-2 border-y border-gray-200">
        <span class="text-sm text-gray-500">Spread: </span>
        <span class="font-medium">${{ orderbookStore.spread }}</span>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <!-- Bids (Buy orders) -->
        <div>
          <div class="text-sm font-medium text-gray-500 mb-2">Bids (Buy)</div>
          <div class="space-y-1">
            <div class="grid grid-cols-3 text-xs text-gray-400 px-2">
              <span>Price</span>
              <span class="text-right">Amount</span>
              <span class="text-right">Orders</span>
            </div>
            <div
              v-for="(bid, index) in orderbookStore.bids"
              :key="index"
              class="grid grid-cols-3 text-sm px-2 py-1 rounded hover:bg-green-50"
            >
              <span class="text-green-600 font-medium">${{ formatPrice(bid.price) }}</span>
              <span class="text-right">{{ formatCrypto(bid.amount, 4) }}</span>
              <span class="text-right text-gray-500">{{ bid.order_count }}</span>
            </div>
            <p v-if="orderbookStore.bids.length === 0" class="text-sm text-gray-400 text-center py-2">
              No bids
            </p>
          </div>
        </div>

        <!-- Asks (Sell orders) -->
        <div>
          <div class="text-sm font-medium text-gray-500 mb-2">Asks (Sell)</div>
          <div class="space-y-1">
            <div class="grid grid-cols-3 text-xs text-gray-400 px-2">
              <span>Price</span>
              <span class="text-right">Amount</span>
              <span class="text-right">Orders</span>
            </div>
            <div
              v-for="(ask, index) in orderbookStore.asks"
              :key="index"
              class="grid grid-cols-3 text-sm px-2 py-1 rounded hover:bg-red-50"
            >
              <span class="text-red-600 font-medium">${{ formatPrice(ask.price) }}</span>
              <span class="text-right">{{ formatCrypto(ask.amount, 4) }}</span>
              <span class="text-right text-gray-500">{{ ask.order_count }}</span>
            </div>
            <p v-if="orderbookStore.asks.length === 0" class="text-sm text-gray-400 text-center py-2">
              No asks
            </p>
          </div>
        </div>
      </div>
    </div>
  </AppCard>
</template>
