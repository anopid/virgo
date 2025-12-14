<script setup lang="ts">
  import { onMounted } from 'vue'
  import { useWalletStore } from '@/domains/wallet/stores/walletStore'
  import { useOrdersStore } from '../stores/ordersStore'
  import { useOrderbookStore } from '../stores/orderbookStore'
  import { usePusher } from '@/shared/composables/usePusher'
  import AppLayout from '@/shared/components/layout/AppLayout.vue'
  import LimitOrderForm from '../components/LimitOrderForm.vue'
  import OrderBook from '../components/OrderBook.vue'
  import OrderList from '../components/OrderList.vue'
  import WalletOverview from '@/domains/wallet/components/WalletOverview.vue'

  const walletStore = useWalletStore()
  const ordersStore = useOrdersStore()
  const orderbookStore = useOrderbookStore()

  usePusher()

  onMounted(async () => {
    await Promise.all([
      walletStore.fetchWallet(),
      ordersStore.fetchOrders(),
      orderbookStore.fetchOrderbook(),
    ])
  })
</script>

<template>
  <AppLayout>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-3 space-y-6">
        <LimitOrderForm />
        <WalletOverview />
      </div>

      <div class="lg:col-span-9 space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Market Info</h3>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-3 bg-gray-50 rounded-lg">
              <span class="block text-gray-500 text-sm">Symbol</span>
              <span class="block font-semibold text-lg">{{ orderbookStore.selectedSymbol }}/USD</span>
            </div>
            <div v-if="orderbookStore.midPrice" class="text-center p-3 bg-gray-50 rounded-lg">
              <span class="block text-gray-500 text-sm">Mid Price</span>
              <span class="block font-semibold text-lg">${{ orderbookStore.midPrice }}</span>
            </div>
            <div v-if="orderbookStore.spread" class="text-center p-3 bg-gray-50 rounded-lg">
              <span class="block text-gray-500 text-sm">Spread</span>
              <span class="block font-semibold text-lg">${{ orderbookStore.spread }}</span>
            </div>
            <div class="text-center p-3 bg-gray-50 rounded-lg">
              <span class="block text-gray-500 text-sm">Open Orders</span>
              <span class="block font-semibold text-lg">{{ ordersStore.openOrders.length }}</span>
            </div>
          </div>
        </div>

        <OrderBook />
      </div>

      <div class="lg:col-span-12">
        <OrderList />
      </div>
    </div>
  </AppLayout>
</template>
