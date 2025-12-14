import { onMounted, onUnmounted, ref, watch } from 'vue'
import type { Channel } from 'pusher-js'
import { getPusherInstance, disconnectPusher, getPusher } from '../services/pusherClient'
import { useAuthStore } from '@/domains/auth/stores/authStore'
import { useWalletStore } from '@/domains/wallet/stores/walletStore'
import { useOrdersStore } from '@/domains/trading/stores/ordersStore'
import { useOrderbookStore } from '@/domains/trading/stores/orderbookStore'
import { useToast } from './useToast'
import type { Order } from '@/domains/trading/types/order.types'
import type { BalanceUpdate } from '@/domains/wallet/types/wallet.types'

interface OrderMatchedData {
  trade: {
    id: number
    buy_order_id: number
    sell_order_id: number
    symbol: string
    price: string
    amount: string
    buyer_fee: string
    seller_fee: string
    created_at: string
  }
  order: Order
  balance_update: BalanceUpdate
}

interface OrderCreatedData {
  order: Order
  balance_update: BalanceUpdate
}

interface OrderCancelledData {
  order: Order
  balance_update: BalanceUpdate
}

interface OrderbookUpdateData {
  symbol: string
  bids: Array<{ price: string; amount: string; order_count: number }>
  asks: Array<{ price: string; amount: string; order_count: number }>
}

export function usePusher() {
  const authStore = useAuthStore()
  const walletStore = useWalletStore()
  const ordersStore = useOrdersStore()
  const orderbookStore = useOrderbookStore()
  const { showToast } = useToast()

  const isConnected = ref(false)
  let userChannel: Channel | null = null
  let orderbookChannel: Channel | null = null

  function initPusher(): void {
    if (isConnected.value) {
      return
    }

    if (!authStore.isAuthenticated || !authStore.token || !authStore.user) {
      return
    }

    const pusher = getPusherInstance(authStore.token)

    userChannel = pusher.subscribe(`private-user.${authStore.user.id}`)

    userChannel.bind('OrderMatched', (data: OrderMatchedData) => {
      ordersStore.updateOrderFromEvent(data.order)
      walletStore.updateFromEvent(data.balance_update)
      showToast({
        type: 'success',
        title: 'Order Matched',
        message: `${data.trade.amount} ${data.trade.symbol} @ $${data.trade.price}`,
      })
    })

    userChannel.bind('OrderCreated', (data: OrderCreatedData) => {
      ordersStore.addOrderFromEvent(data.order)
      walletStore.updateFromEvent(data.balance_update)
    })

    userChannel.bind('OrderCancelled', (data: OrderCancelledData) => {
      ordersStore.updateOrderFromEvent(data.order)
      walletStore.updateFromEvent(data.balance_update)
      showToast({
        type: 'info',
        title: 'Order Cancelled',
        message: `Order #${data.order.id} has been cancelled`,
      })
    })

    subscribeToOrderbook(orderbookStore.selectedSymbol)

    isConnected.value = true
  }

  function subscribeToOrderbook(symbol: string): void {
    const pusher = getPusher()
    if (!pusher) return

    if (orderbookChannel) {
      pusher.unsubscribe(`orderbook.${orderbookStore.selectedSymbol}`)
    }

    orderbookChannel = pusher.subscribe(`orderbook.${symbol}`)

    orderbookChannel.bind('OrderbookUpdated', (data: OrderbookUpdateData) => {
      orderbookStore.updateFromEvent(data)
    })
  }

  function switchOrderbookChannel(newSymbol: string): void {
    subscribeToOrderbook(newSymbol)
  }

  function cleanup(): void {
    disconnectPusher()
    userChannel = null
    orderbookChannel = null
    isConnected.value = false
  }

  onMounted(() => {
    initPusher()
  })

  onUnmounted(() => {
    cleanup()
  })

  watch(
    () => authStore.user,
    (newUser, oldUser) => {
      if (newUser && !oldUser && !isConnected.value) {
        initPusher()
      } else if (!newUser && oldUser) {
        cleanup()
      }
    }
  )

  return {
    isConnected,
    initPusher,
    switchOrderbookChannel,
    cleanup,
  }
}
