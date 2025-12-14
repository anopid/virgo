import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { orderbookService } from '../services/orderbookService'
import type { Orderbook, OrderbookEntry } from '../types/orderbook.types'

export const useOrderbookStore = defineStore('orderbook', () => {
  // State
  const orderbook = ref<Orderbook | null>(null)
  const selectedSymbol = ref<string>('BTC')
  const loading = ref(false)

  // Getters
  const bids = computed((): OrderbookEntry[] => orderbook.value?.bids ?? [])
  const asks = computed((): OrderbookEntry[] => orderbook.value?.asks ?? [])

  const spread = computed((): string | null => {
    if (!bids.value.length || !asks.value.length) return null
    const bestBid = parseFloat(bids.value[0].price)
    const bestAsk = parseFloat(asks.value[0].price)
    return (bestAsk - bestBid).toFixed(2)
  })

  const midPrice = computed((): string | null => {
    if (!bids.value.length || !asks.value.length) return null
    const bestBid = parseFloat(bids.value[0].price)
    const bestAsk = parseFloat(asks.value[0].price)
    return ((bestBid + bestAsk) / 2).toFixed(2)
  })

  // Actions
  async function fetchOrderbook(symbol?: string): Promise<void> {
    const sym = symbol ?? selectedSymbol.value
    loading.value = true
    try {
      orderbook.value = await orderbookService.getOrderbook(sym)
      selectedSymbol.value = sym
    } finally {
      loading.value = false
    }
  }

  function setSymbol(symbol: string): void {
    selectedSymbol.value = symbol
    fetchOrderbook(symbol)
  }

  function updateFromEvent(update: Partial<Orderbook>): void {
    if (!orderbook.value) {
      orderbook.value = {
        symbol: update.symbol || selectedSymbol.value,
        bids: update.bids || [],
        asks: update.asks || [],
      }
      return
    }
    if (update.bids) orderbook.value.bids = update.bids
    if (update.asks) orderbook.value.asks = update.asks
    if (update.symbol) orderbook.value.symbol = update.symbol
  }

  return {
    orderbook,
    selectedSymbol,
    loading,
    bids,
    asks,
    spread,
    midPrice,
    fetchOrderbook,
    setSymbol,
    updateFromEvent,
  }
})
