import { computed } from 'vue'
import { useWalletStore } from '@/domains/wallet/stores/walletStore'
import { useOrdersStore } from '@/domains/trading/stores/ordersStore'
import { useOrderbookStore } from '@/domains/trading/stores/orderbookStore'
import { usePusher } from '@/shared/composables/usePusher'
import { useToast } from '@/shared/composables/useToast'
import type { PlaceOrderData, OrderSide } from '../types/order.types'

export function useTrading() {
  const walletStore = useWalletStore()
  const ordersStore = useOrdersStore()
  const orderbookStore = useOrderbookStore()
  const { switchOrderbookChannel } = usePusher()
  const { showSuccess, showError } = useToast()

  const selectedSymbol = computed(() => orderbookStore.selectedSymbol)

  const canPlaceOrder = computed(
    () =>
      (side: OrderSide, amount: string, price: string): boolean => {
        const amountNum = parseFloat(amount) || 0
        const priceNum = parseFloat(price) || 0
        const total = amountNum * priceNum

        if (side === 'buy') {
          return parseFloat(walletStore.usdBalance) >= total
        } else {
          const available = walletStore.availableBalance(orderbookStore.selectedSymbol)
          return parseFloat(available) >= amountNum
        }
      }
  )

  async function initialize(): Promise<void> {
    await Promise.all([
      walletStore.fetchWallet(),
      ordersStore.fetchOrders(),
      orderbookStore.fetchOrderbook(),
    ])
  }

  async function placeOrder(data: PlaceOrderData): Promise<void> {
    try {
      await ordersStore.placeOrder(data)
      showSuccess(
        'Order Placed',
        `${data.side.toUpperCase()} ${data.amount} ${data.symbol} @ $${data.price}`
      )
    } catch (error: unknown) {
      const errorMessage =
        error instanceof Error
          ? error.message
          : (error as { response?: { data?: { message?: string } } })?.response?.data?.message ||
            'Failed to place order'
      showError('Order Failed', errorMessage)
      throw error
    }
  }

  async function cancelOrder(orderId: number): Promise<void> {
    try {
      await ordersStore.cancelOrder(orderId)
      showSuccess('Order Cancelled', `Order #${orderId} cancelled successfully`)
    } catch (error: unknown) {
      const errorMessage =
        error instanceof Error
          ? error.message
          : (error as { response?: { data?: { message?: string } } })?.response?.data?.message ||
            'Failed to cancel order'
      showError('Cancel Failed', errorMessage)
      throw error
    }
  }

  function changeSymbol(symbol: string): void {
    orderbookStore.setSymbol(symbol)
    switchOrderbookChannel(symbol)
  }

  return {
    selectedSymbol,
    canPlaceOrder,
    initialize,
    placeOrder,
    cancelOrder,
    changeSymbol,
  }
}
