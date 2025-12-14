import { apiClient } from '@/shared/services/apiClient'
import type { Order, PlaceOrderData, OrderFilters, OrdersResponse, OrderResponse } from '../types/order.types'

export const orderService = {
  async getOrders(filters?: OrderFilters): Promise<Order[]> {
    const params = new URLSearchParams()
    if (filters?.symbol) params.append('symbol', filters.symbol)
    if (filters?.side) params.append('side', filters.side)
    if (filters?.status) params.append('status', String(filters.status))

    const response = await apiClient.get<OrdersResponse>(`/orders?${params}`)
    return response.orders
  },

  async placeOrder(data: PlaceOrderData): Promise<Order> {
    const response = await apiClient.post<OrderResponse>('/orders', data)
    return response.order
  },

  async cancelOrder(orderId: number): Promise<Order> {
    const response = await apiClient.post<OrderResponse>(`/orders/${orderId}/cancel`)
    return response.order
  },
}
