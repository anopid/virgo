export interface OrderbookEntry {
  price: string
  amount: string
  order_count: number
}

export interface Orderbook {
  symbol: string
  bids: OrderbookEntry[]
  asks: OrderbookEntry[]
}
