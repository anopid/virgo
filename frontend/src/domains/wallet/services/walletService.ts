import { apiClient } from '@/shared/services/apiClient'
import type { Wallet } from '../types/wallet.types'

interface ProfileResponse {
  wallet: Wallet
}

export const walletService = {
  async getWallet(): Promise<Wallet> {
    const response = await apiClient.get<ProfileResponse>('/profile')
    return response.wallet
  },
}
