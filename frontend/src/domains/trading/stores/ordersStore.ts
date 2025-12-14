import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { orderService } from '../services/orderService'
import type { Order, PlaceOrderData, OrderFilters } from '../types/order.types'

export const useOrdersStore = defineStore('orders', () => {
  // State
  const orders = ref<Order[]>([])
  const filters = ref<OrderFilters>({})
  const loading = ref(false)
  const submitting = ref(false)

  // Getters
  const openOrders = computed(() => orders.value.filter((o) => o.status === 1))

  const filteredOrders = computed(() => {
    let result = orders.value
    if (filters.value.symbol) {
      result = result.filter((o) => o.symbol === filters.value.symbol)
    }
    if (filters.value.side) {
      result = result.filter((o) => o.side === filters.value.side)
    }
    if (filters.value.status) {
      result = result.filter((o) => o.status === filters.value.status)
    }
    return result
  })

  // Actions
  async function fetchOrders(): Promise<void> {
    loading.value = true
    try {
      orders.value = await orderService.getOrders()
    } finally {
      loading.value = false
    }
  }

  async function placeOrder(data: PlaceOrderData): Promise<Order> {
    submitting.value = true
    try {
      const order = await orderService.placeOrder(data)
      orders.value.unshift(order)
      return order
    } finally {
      submitting.value = false
    }
  }

  async function cancelOrder(orderId: number): Promise<void> {
    const order = await orderService.cancelOrder(orderId)
    const index = orders.value.findIndex((o) => o.id === orderId)
    if (index !== -1) {
      orders.value[index] = order
    }
  }

  function setFilters(newFilters: OrderFilters): void {
    filters.value = newFilters
  }

  function updateOrderFromEvent(updated: Order): void {
    const index = orders.value.findIndex((o) => o.id === updated.id)
    if (index !== -1) {
      orders.value[index] = updated
    }
  }

  function addOrderFromEvent(order: Order): void {
    const exists = orders.value.some((o) => o.id === order.id)
    if (!exists) {
      orders.value.unshift(order)
    }
  }

  return {
    orders,
    filters,
    loading,
    submitting,
    openOrders,
    filteredOrders,
    fetchOrders,
    placeOrder,
    cancelOrder,
    setFilters,
    updateOrderFromEvent,
    addOrderFromEvent,
  }
})
