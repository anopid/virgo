<script setup lang="ts">
  import { onMounted, ref, watch } from 'vue'
  import { useOrdersStore } from '../stores/ordersStore'
  import { useWalletStore } from '@/domains/wallet/stores/walletStore'
  import { useToast } from '@/shared/composables/useToast'
  import AppCard from '@/shared/components/ui/AppCard.vue'
  import AppButton from '@/shared/components/ui/AppButton.vue'
  import AppBadge from '@/shared/components/ui/AppBadge.vue'
  import AppSpinner from '@/shared/components/ui/AppSpinner.vue'
  import AppSelect from '@/shared/components/ui/AppSelect.vue'
  import { formatPrice, formatCrypto, formatDate } from '@/shared/utils/formatters'
  import { OrderStatusLabel, OrderStatusColor, type OrderSide, type OrderStatus } from '../types/order.types'

  const ordersStore = useOrdersStore()
  const walletStore = useWalletStore()
  const { showSuccess, showError } = useToast()

  const cancellingId = ref<number | null>(null)
  const symbolFilter = ref('')
  const sideFilter = ref('')
  const statusFilter = ref('')

  const symbolOptions = [
    { value: '', label: 'All Symbols' },
    { value: 'BTC', label: 'BTC' },
    { value: 'ETH', label: 'ETH' },
  ]

  const sideOptions = [
    { value: '', label: 'All Sides' },
    { value: 'buy', label: 'Buy' },
    { value: 'sell', label: 'Sell' },
  ]

  const statusOptions = [
    { value: '', label: 'All Status' },
    { value: '1', label: 'Open' },
    { value: '2', label: 'Filled' },
    { value: '3', label: 'Cancelled' },
  ]

  watch([symbolFilter, sideFilter, statusFilter], () => {
    ordersStore.setFilters({
      symbol: symbolFilter.value || undefined,
      side: (sideFilter.value as OrderSide) || undefined,
      status: statusFilter.value ? (Number(statusFilter.value) as OrderStatus) : undefined,
    })
  })

  onMounted(async () => {
    await ordersStore.fetchOrders()
  })

  async function handleCancel(orderId: number): Promise<void> {
    cancellingId.value = orderId
    try {
      await ordersStore.cancelOrder(orderId)
      showSuccess('Order Cancelled', `Order #${orderId} has been cancelled`)
      await walletStore.fetchWallet()
    } catch (e: unknown) {
      const err = e as { response?: { data?: { message?: string } } }
      showError('Cancel Failed', err.response?.data?.message || 'Failed to cancel order')
    } finally {
      cancellingId.value = null
    }
  }

  function getSideClass(side: string): string {
    return side === 'buy' ? 'text-green-600' : 'text-red-600'
  }
</script>

<template>
  <AppCard title="My Orders">
    <div class="flex gap-4 mb-4">
      <div class="w-1/3">
        <AppSelect v-model="symbolFilter" :options="symbolOptions" placeholder="Symbol" />
      </div>
      <div class="w-1/3">
        <AppSelect v-model="sideFilter" :options="sideOptions" placeholder="Side" />
      </div>
      <div class="w-1/3">
        <AppSelect v-model="statusFilter" :options="statusOptions" placeholder="Status" />
      </div>
    </div>

    <div v-if="ordersStore.loading" class="flex justify-center py-8">
      <AppSpinner />
    </div>

    <div v-else class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Symbol</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Side</th>
            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Filled</th>
            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr
            v-for="order in ordersStore.filteredOrders"
            :key="order.id"
            class="hover:bg-gray-50"
          >
            <td class="px-4 py-3 text-sm font-medium text-gray-900">#{{ order.id }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ order.symbol }}</td>
            <td class="px-4 py-3 text-sm font-medium" :class="getSideClass(order.side)">
              {{ order.side.toUpperCase() }}
            </td>
            <td class="px-4 py-3 text-sm text-right text-gray-900">
              ${{ formatPrice(order.price) }}
            </td>
            <td class="px-4 py-3 text-sm text-right text-gray-900">
              {{ formatCrypto(order.amount, 4) }}
            </td>
            <td class="px-4 py-3 text-sm text-right text-gray-900">
              {{ formatCrypto(order.filled_amount, 4) }}
            </td>
            <td class="px-4 py-3 text-center">
              <AppBadge :variant="OrderStatusColor[order.status]">
                {{ OrderStatusLabel[order.status] }}
              </AppBadge>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">
              {{ formatDate(order.created_at) }}
            </td>
            <td class="px-4 py-3 text-center">
              <AppButton
                v-if="order.status === 1"
                variant="danger"
                size="sm"
                :loading="cancellingId === order.id"
                @click="handleCancel(order.id)"
              >
                Cancel
              </AppButton>
              <span v-else class="text-gray-400">-</span>
            </td>
          </tr>
          <tr v-if="ordersStore.filteredOrders.length === 0">
            <td colspan="9" class="px-4 py-8 text-center text-gray-500">No orders found</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppCard>
</template>
