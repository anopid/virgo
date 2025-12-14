export type OrderSide = 'buy' | 'sell'
export type OrderStatus = 1 | 2 | 3 // open, filled, cancelled

export const OrderStatusLabel: Record<OrderStatus, string> = {
  1: 'Open',
  2: 'Filled',
  3: 'Cancelled',
}

export const OrderStatusColor: Record<OrderStatus, 'blue' | 'green' | 'gray'> = {
  1: 'blue',
  2: 'green',
  3: 'gray',
}

export interface Order {
  id: number
  symbol: string
  side: OrderSide
  price: string
  amount: string
  filled_amount: string
  status: OrderStatus
  created_at: string
}

export interface PlaceOrderData {
  symbol: string
  side: OrderSide
  price: string
  amount: string
}

export interface OrderFilters {
  symbol?: string
  side?: OrderSide
  status?: OrderStatus
}

export interface OrderResponse {
  order: Order
  message: string
}

export interface OrdersResponse {
  orders: Order[]
}
