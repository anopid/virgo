import { apiClient } from '@/shared/services/apiClient'
import type { Orderbook } from '../types/orderbook.types'

export const orderbookService = {
  async getOrderbook(symbol: string): Promise<Orderbook> {
    return apiClient.get<Orderbook>(`/orderbook?symbol=${symbol}`)
  },
}
